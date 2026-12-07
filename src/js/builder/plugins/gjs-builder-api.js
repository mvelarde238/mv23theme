/**
 * Builder Extension API (v1)
 *
 * Stable facade over the builder internals (__tempID, temporalCompStore,
 * datastoreDefaults, undo stack...) so that third-party plugins can read and
 * edit components without depending on them. Exposed as `editor.builderApi`.
 *
 * Field values are always addressed with dotted paths relative to the component
 * datastore: 'heading.content', 'tagline.html_tag', 'items.0.title'.
 *
 * Reference: src/js/builder/docs/BUILDER-EXTENSION-API.md
 *
 * Must load after gjsExtendComponents and gjsDatastoreUndo.
 */
window.gjsBuilderApi = function (editor) {
    const API_VERSION = 1;

    const undo = editor.datastoreUndo;
    if (!undo || typeof editor.applyDatastoreChange !== 'function') {
        console.error('[builderApi] gjsExtendComponents and gjsDatastoreUndo must load before gjsBuilderApi.');
        return;
    }

    /* ------------------------------------------------------------------ */
    /*  Helpers                                                            */
    /* ------------------------------------------------------------------ */

    // Never allowed as a path segment (prototype pollution).
    const FORBIDDEN_SEGMENTS = ['__proto__', 'prototype', 'constructor'];

    const config = () => editor.getConfig();
    const store = () => config().temporalCompStore || {};
    const hasOwn = (object, key) => Object.prototype.hasOwnProperty.call(object, key);
    const isObject = (value) => value !== null && typeof value === 'object' && !Array.isArray(value);
    const clone = (value) => (value !== null && typeof value === 'object') ? JSON.parse(JSON.stringify(value)) : value;
    const isEqual = (a, b) => (window._ && typeof window._.isEqual === 'function')
        ? window._.isEqual(a, b)
        : JSON.stringify(a) === JSON.stringify(b);

    function fail(code, message) {
        const error = new Error(message);
        error.code = code;
        return error;
    }

    function assertComponent(component) {
        if (!component || typeof component.get !== 'function' || !component.attributes) {
            throw fail('invalid_component', 'Expected a GrapesJS component.');
        }
    }

    /** 'a.b[0].c' | 'a.b.0.c' => ['a', 'b', '0', 'c'] */
    function parsePath(path) {
        if (typeof path !== 'string' || !path.trim()) {
            throw fail('invalid_path', 'Empty field path.');
        }
        const segments = path.replace(/\[(\d+)\]/g, '.$1').split('.');
        segments.forEach((segment) => {
            if (!segment || FORBIDDEN_SEGMENTS.indexOf(segment) !== -1) {
                throw fail('invalid_path', 'Invalid field path "' + path + '".');
            }
        });
        // '__' keys are internal (__type, __tab, __id...)
        if (segments[0].indexOf('__') === 0) {
            throw fail('invalid_path', 'Reserved field path "' + path + '".');
        }
        return segments;
    }

    function getPath(source, segments) {
        let current = source;
        for (let i = 0; i < segments.length; i++) {
            if (current === null || typeof current !== 'object' || !hasOwn(current, segments[i])) return undefined;
            current = current[segments[i]];
        }
        return current;
    }

    /**
     * Writes `value` at `segments` inside `target`, creating missing containers.
     * Array indexes must exist, except that `canAppend` allows index === length.
     */
    function setPath(target, segments, value, canAppend) {
        let current = target;
        for (let i = 0; i < segments.length; i++) {
            const segment = segments[i];

            if (Array.isArray(current)) {
                const index = Number(segment);
                const inRange = Number.isInteger(index) && index >= 0
                    && (index < current.length || (canAppend && index === current.length));
                if (!inRange) throw fail('invalid_path', 'Index "' + segment + '" is out of range.');
            } else if (!isObject(current)) {
                throw fail('invalid_path', 'Cannot write inside a scalar value.');
            }

            if (i === segments.length - 1) {
                current[segment] = value;
                return;
            }

            let next = hasOwn(current, segment) ? current[segment] : undefined;
            if (next === undefined || next === null) {
                next = /^\d+$/.test(segments[i + 1]) ? [] : {};
                current[segment] = next;
            } else if (typeof next !== 'object') {
                throw fail('invalid_path', 'Cannot write inside "' + segments.slice(0, i + 1).join('.') + '": it is not an object.');
            }
            current = next;
        }
    }

    /* ------------------------------------------------------------------ */
    /*  Identity, structure and catalog                                    */
    /* ------------------------------------------------------------------ */

    /** Session-scoped id of a component (changes on every page load). */
    function getId(component) {
        return component && component.attributes && component.attributes.__tempID || null;
    }

    function getComponent(id) {
        const wrapper = editor.getWrapper();
        let found = null;
        if (id && wrapper) {
            wrapper.onAll((component) => {
                if (!found && getId(component) === id) found = component;
            });
        }
        return found;
    }

    function getSelection() {
        return editor.getSelected() || null;
    }

    /** The `page-content` component (or the wrapper when there is none). */
    function getContentRoot() {
        const wrapper = editor.getWrapper();
        if (!wrapper) return null;
        return wrapper.findType('page-content')[0] || wrapper;
    }

    function getTypeDefinition(type) {
        return (config().groups || []).find((group) => group.id === type) || null;
    }

    /** Component types known to the builder. `block`: listed in the Blocks panel. */
    function getCatalog() {
        const blocks = config().blocksControl || {};
        return (config().groups || []).map((group) => {
            const data = group.builder_data || {};
            return {
                type: group.id,
                label: group.title || group.id,
                category: data.block_category || null,
                block: !blocks[group.id] || blocks[group.id].render !== false,
                sharesDatastoreWith: data.share_datastore_with || null
            };
        });
    }

    const fieldNamesCache = {};

    /** Data fields declared by a type (tabs excluded), or null when unknown. */
    function getFieldNames(type) {
        if (!hasOwn(fieldNamesCache, type)) {
            const group = getTypeDefinition(type);
            fieldNamesCache[type] = group
                ? (group.fields || []).filter((field) => field.name && field.type !== 'Tab').map((field) => field.name)
                : null;
        }
        return fieldNamesCache[type];
    }

    /* ------------------------------------------------------------------ */
    /*  Reading                                                            */
    /* ------------------------------------------------------------------ */

    /** Component that really owns the datastore (flipbox-front/back share their parent's). */
    function ownerOf(component) {
        assertComponent(component);
        return editor.resolveDatastoreOwner(component) || component;
    }

    function modelOf(component) {
        const id = getId(ownerOf(component));
        return (id && store()[id]) || null;
    }

    /** Copy of the component data without internal '__' keys, or null. */
    function getData(component) {
        const model = modelOf(component);
        if (!model) return null;
        const attributes = model.datastore.attributes;
        const data = {};
        Object.keys(attributes).forEach((key) => {
            if (key.indexOf('__') !== 0) data[key] = clone(attributes[key]);
        });
        return data;
    }

    function getField(component, path) {
        const model = modelOf(component);
        if (!model) return undefined;
        return clone(getPath(model.datastore.attributes, parsePath(path)));
    }

    function fieldSelector(fields) {
        if (typeof fields === 'function') return fields;
        if (isObject(fields)) return (type) => fields[type] || null;
        return null;
    }

    function readFields(component, select, includeEmpty) {
        const model = modelOf(component);
        if (!model) return null;
        if (!select) return getData(component);

        const paths = select(component.get('type'), component);
        if (!paths) return null;

        const data = {};
        paths.forEach((path) => {
            let value;
            try {
                value = getPath(model.datastore.attributes, parsePath(path));
            } catch (error) {
                return;
            }
            const empty = value === undefined || value === null || value === '';
            if (empty && !includeEmpty) return;
            data[path] = empty ? '' : clone(value);
        });
        return data;
    }

    /**
     * Compact tree of a component and its descendants.
     *
     * options.fields       Which data to include: { [type]: ['a.b', ...] } or a
     *                      function (type, component) => string[] | null.
     *                      Omit it to get the whole datastore of every node.
     * options.maxDepth     Levels below `root` to visit (default: all).
     * options.includeEmpty Keep empty fields as '' (default: false).
     *
     * Node: { id, type, data, children?, sharesDatastoreWith? }. Components that
     * are not builder-managed are skipped (their children are kept).
     */
    function serialize(root, options) {
        assertComponent(root);
        options = options || {};
        const select = fieldSelector(options.fields);
        const maxDepth = typeof options.maxDepth === 'number' ? options.maxDepth : Infinity;

        const visit = (component, depth) => {
            const children = [];
            if (depth < maxDepth) {
                component.components().forEach((child) => {
                    visit(child, depth + 1).forEach((node) => children.push(node));
                });
            }

            const id = getId(component);
            if (!id) return children;

            const owner = ownerOf(component);
            const node = { id: id, type: component.get('type') };
            if (owner !== component) {
                node.sharesDatastoreWith = getId(owner);
                node.data = null;
            } else {
                node.data = readFields(component, select, !!options.includeEmpty);
            }
            if (children.length) node.children = children;
            return [node];
        };

        const nodes = visit(root, 0);
        return nodes.length === 1
            ? nodes[0]
            : { id: null, type: root.get('type'), data: null, children: nodes };
    }

    /* ------------------------------------------------------------------ */
    /*  Writing: transaction, patch, insert, remove, refresh               */
    /* ------------------------------------------------------------------ */

    let txDepth = 0;

    /** Datastore owners written inside the open transaction: id => { component, changed }. */
    let pending = null;

    function touch(owner, changed) {
        const id = getId(owner);
        const entry = pending.get(id) || { component: owner, changed: {} };
        Object.assign(entry.changed, changed || {});
        pending.set(id, entry);
    }

    /** Make the canvas and the settings sidebar reflect the datastore of a component. */
    function refreshNow(component, changed) {
        const owner = ownerOf(component);
        const model = modelOf(owner);
        if (!model) return;

        const id = getId(owner);
        // The selected component has a debounced handler waiting: this call replaces it.
        const active = config().activeDatastore;
        if (active && active.componentId === id && active.handler && active.handler.cancel) {
            active.handler.cancel();
        }

        const keys = changed ? Object.keys(changed) : [];
        editor.applyDatastoreChange(model, owner, keys.length ? changed : undefined);
        // Re-selecting the component must not leave undo entries of its own.
        editor.UndoManager.skip(() => {
            undo.resyncFields(id, keys.length ? keys : null);
            undo.refreshSettings(id);
        });
    }

    function flushPending() {
        const entries = Array.from(pending.values());
        pending.clear();
        entries.forEach((entry) => refreshNow(entry.component, entry.changed));
    }

    /**
     * Runs `fn` as one undoable step: a single Ctrl+Z reverts everything done
     * inside (patches, inserts, removals) and a single Ctrl+Y restores it.
     * Components written inside are refreshed once, when `fn` ends. If `fn`
     * throws, everything already done is reverted and the error is re-thrown.
     * The callback must be synchronous. Nested calls join the outer one.
     *
     * @param {string}   [label] Text for the History panel.
     * @param {Function} fn      Receives the API as argument.
     */
    function transaction(label, fn) {
        if (typeof label === 'function') {
            fn = label;
            label = '';
        }
        if (typeof fn !== 'function') {
            throw fail('invalid_argument', 'transaction() needs a callback.');
        }
        if (txDepth > 0) return fn(api);

        txDepth = 1;
        pending = new Map();
        undo.beginBatch(label || '');

        let result;
        try {
            result = fn(api);
            if (result && typeof result.then === 'function') {
                throw fail('async_callback', 'transaction() callbacks must be synchronous.');
            }
            flushPending();
        } catch (error) {
            pending = null;
            txDepth = 0;
            undo.cancelBatch();
            throw error;
        }

        pending = null;
        txDepth = 0;
        undo.endBatch();
        return result;
    }

    /**
     * Writes datastore fields. `changes` maps dotted paths to values.
     * Returns the paths whose value actually changed.
     *
     * options.strict  Reject paths whose first segment is not a field of the
     *                 component type (default: true).
     * options.label   History label (when called outside a transaction).
     */
    function patch(component, changes, options) {
        options = options || {};
        if (!isObject(changes)) {
            throw fail('invalid_argument', 'patch() expects an object of path => value.');
        }

        return transaction(options.label || '', () => {
            const owner = ownerOf(component);
            const model = modelOf(owner);
            if (!model) throw fail('no_datastore', 'The component has no editable data.');

            const datastore = model.datastore;
            const allowed = options.strict === false ? null : getFieldNames(owner.get('type'));
            const next = {};
            const changedPaths = [];

            Object.keys(changes).forEach((path) => {
                const segments = parsePath(path);
                const top = segments[0];
                if (allowed && allowed.indexOf(top) === -1) {
                    throw fail('unknown_field', '"' + top + '" is not a field of "' + owner.get('type') + '".');
                }

                const value = clone(changes[path]);
                if (!isEqual(getPath(datastore.attributes, segments), value)) changedPaths.push(path);

                // Top-level values are replaced as a whole: edit a private copy.
                if (!hasOwn(next, top)) next[top] = clone(datastore.get(top));
                setPath(next, segments, value, false);
            });

            const effective = {};
            Object.keys(next).forEach((key) => {
                if (!isEqual(next[key], datastore.get(key))) effective[key] = next[key];
            });
            if (Object.keys(effective).length) {
                datastore.set(effective);
                touch(owner, effective);
            }
            return changedPaths;
        });
    }

    /** { type, data?, children?, ...props } => GrapesJS component definition. */
    function toDefinition(node, strict) {
        if (!isObject(node) || typeof node.type !== 'string' || !node.type) {
            throw fail('invalid_node', 'Every node needs a "type".');
        }
        const type = node.type;
        if (!getTypeDefinition(type)) {
            throw fail('unknown_type', 'Unknown component type "' + type + '".');
        }

        const definition = {};
        Object.keys(node).forEach((key) => {
            if (['type', 'data', 'children', 'components'].indexOf(key) === -1) definition[key] = node[key];
        });
        definition.type = type;

        if (node.data !== undefined && node.data !== null) {
            if (!isObject(node.data)) throw fail('invalid_node', '"data" must be an object.');
            const allowed = strict ? getFieldNames(type) : null;
            const defaults = {};
            Object.keys(node.data).forEach((path) => {
                const segments = parsePath(path);
                if (allowed && allowed.indexOf(segments[0]) === -1) {
                    throw fail('unknown_field', '"' + segments[0] + '" is not a field of "' + type + '".');
                }
                setPath(defaults, segments, clone(node.data[path]), true);
            });
            definition.datastoreDefaults = defaults;
        }

        const children = node.children || node.components;
        if (children && children.length) {
            definition.components = children.map((child) => toDefinition(child, strict));
        }

        // Same flag the "Quick add" templates use: no template picker over a filled section.
        if (type === 'section') definition['__temp-template-selected'] = true;

        return definition;
    }

    /**
     * Creates components inside `parent`. `nodes` is a node or an array of nodes:
     * { type, data?, children? } where `data` maps dotted paths to initial values
     * (the datastore defaults). Returns the created top-level components.
     *
     * options.at      Position among the children of `parent` (default: end).
     * options.strict  Reject unknown fields (default: true).
     * options.force   Insert even if the parent is not droppable.
     * options.label   History label (when called outside a transaction).
     */
    function insert(parent, nodes, options) {
        options = options || {};
        assertComponent(parent);
        if (parent.get('droppable') === false && !options.force) {
            throw fail('not_droppable', 'The component "' + parent.get('type') + '" does not accept children.');
        }

        const definitions = (Array.isArray(nodes) ? nodes : [nodes])
            .map((node) => toDefinition(node, options.strict !== false));

        return transaction(options.label || '', () => {
            const added = parent.append(definitions, typeof options.at === 'number' ? { at: options.at } : {});
            return Array.isArray(added) ? added : [added];
        });
    }

    /** Removes a component (and its datastore). */
    function remove(component, options) {
        options = options || {};
        assertComponent(component);
        if (component.get('removable') === false) {
            throw fail('not_removable', 'The component "' + component.get('type') + '" cannot be removed.');
        }
        return transaction(options.label || '', () => {
            component.remove();
            return true;
        });
    }

    /**
     * Re-renders a component from its datastore (canvas, settings sidebar and
     * the same side effects as a manual edit). Needed after writing a
     * datastore directly; patch() already does it. Inside a transaction the
     * refresh is deferred to the end.
     */
    function refresh(component) {
        const owner = ownerOf(component);
        if (txDepth > 0) {
            touch(owner);
        } else {
            refreshNow(owner);
        }
    }

    /* ------------------------------------------------------------------ */
    /*  Public surface                                                     */
    /* ------------------------------------------------------------------ */

    const api = Object.freeze({
        version: API_VERSION,
        getId: getId,
        getComponent: getComponent,
        getSelection: getSelection,
        getContentRoot: getContentRoot,
        getCatalog: getCatalog,
        getTypeDefinition: getTypeDefinition,
        getData: getData,
        getField: getField,
        serialize: serialize,
        transaction: transaction,
        patch: patch,
        insert: insert,
        remove: remove,
        refresh: refresh
    });

    editor.builderApi = api;
};
