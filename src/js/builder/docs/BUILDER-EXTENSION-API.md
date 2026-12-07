# Builder Extension API (v1)

Contrato público para que plugins de WordPress extiendan Ultimate Builder sin depender de sus internos (`__tempID`, `temporalCompStore`, `viewCache`, pila de undo…).

- **Versión:** `1`. Disponible como `Ultimate_Builder::EXTENSION_API_VERSION` (PHP), `BUILDER_GLOBALS.extension_api_version` y `editor.builderApi.version` (JS).
- **Compatibilidad:** dentro de la v1 los cambios son aditivos; un cambio incompatible sube la versión. Lo que no aparece en este documento es interno y puede cambiar.
- **Código:** `src/js/builder/plugins/gjs-builder-api.js` (fachada), `gjs-datastore-undo.js` (lotes de undo) y `libs/ultimate-builder/classes/Ultimate_Builder.php` (carga de plugins y *globals*).

---

## 1. Cargar un plugin GrapesJS desde otro plugin de WordPress (PHP)

```php
add_filter( 'ultimate_builder.gjs_plugins', function ( $plugins ) {
	foreach ( $plugins as $plugin ) {
		if ( 'miPlugin' === $plugin['name'] ) {
			return $plugins; // el filtro se aplica varias veces por petición: debe ser idempotente
		}
	}

	$plugins[] = array(
		'name'       => 'miPlugin',          // window.miPlugin = function ( editor ) { … }
		'handler'    => 'mi-plugin-gjs',     // handle de WordPress
		'isExternal' => true,
		'url'        => plugins_url( 'build/gjs-plugin.js', __FILE__ ),
		'version'    => '1.0.0',
		'deps'       => array( 'wp-i18n' ),  // se suman a 'uf-field-ultimate-builder'
		'hasCss'     => true,
		'css_url'    => plugins_url( 'build/gjs-plugin.css', __FILE__ ),
	);

	return $plugins;
} );
```

| Clave | Tipo | Descripción |
|---|---|---|
| `name` | string | Nombre del global `window[name]`: una función `function ( editor, options )` que el builder ejecuta al iniciar. |
| `handler` | string | Handle de WordPress del script. |
| `isExternal` | bool | `true` para plugins de terceros (se registran con `url`). |
| `url` | string | URL del script. Sin ella se usa `assets/js/gjs-plugins/{handler}.js` del theme. |
| `version` | string | Versión del asset. Por defecto, la del builder. |
| `deps` | string[] | Dependencias extra. `uf-field-ultimate-builder` siempre se incluye. |
| `in_footer` | bool | Imprimir en el footer. Déjalo en `false` salvo que estés seguro: el plugin debe existir antes de que el builder inicie. |
| `hasCss` | bool | Encola la hoja `{handler}-style`. |
| `css_url` | string | URL del CSS. Por defecto `assets/js/gjs-plugins/{handler}.css`. |

Los plugins se ejecutan en el orden del array. `gjsBuilderApi` va después de `gjsExtendComponents` y `gjsDatastoreUndo`, y los externos se añaden al final, así que `editor.builderApi` ya existe cuando corre tu plugin (el contenido de la página se carga después).

## 2. Datos para tu JavaScript: `ultimate_builder.globals`

```php
add_filter( 'ultimate_builder.globals', function ( $globals, $post_id ) {
	$globals['miPlugin'] = array( 'restUrl' => rest_url( 'mi-plugin/v1/' ) );
	return $globals;
}, 10, 2 );
```

Queda disponible en JS como `BUILDER_GLOBALS.miPlugin`. Prefija siempre tus claves.

## 3. `editor.builderApi`

Los ids de componente (`cmp_…`) son **de sesión**: cambian en cada carga y no deben guardarse.

| Método | Descripción |
|---|---|
| `version` | `1`. |
| `getContentRoot()` | Componente `page-content` (el *wrapper* si no existe). |
| `getSelection()` | Componente seleccionado o `null`. |
| `getId( component )` · `getComponent( id )` | Id de sesión ↔ componente. |
| `getCatalog()` | Tipos disponibles: `[{ type, label, category, block, sharesDatastoreWith }]`. `block` indica si aparece en el panel de bloques. |
| `getTypeDefinition( type )` | Definición del tipo (`fields`, `builder_data`…) tal como la envía PHP. |
| `getData( component )` | Copia de los datos del componente (sin claves `__`) o `null`. |
| `getField( component, path )` | Valor de un campo por ruta. |
| `serialize( root, options )` | Árbol compacto. Opciones: `fields` (`{ tipo: ['ruta', …] }` o `( type, component ) => string[] \| null`; sin `fields` devuelve todo el datastore), `maxDepth`, `includeEmpty`. Nodo: `{ id, type, data, children?, sharesDatastoreWith? }`. |
| `transaction( label?, fn )` | Agrupa todo lo que haga `fn` en un solo paso de undo (ver [4](#4-transacciones-y-deshacer)). |
| `patch( component, changes, options? )` | Escribe campos por ruta. |
| `insert( parent, nodes, options? )` | Crea componentes. |
| `remove( component, options? )` | Elimina un componente. |
| `refresh( component )` | Re-renderiza canvas y panel de ajustes desde el datastore. |

**Rutas de campo:** `heading.content`, `tagline.html_tag`, `items.0.title` o `items[0].title`. Se rechazan `__proto__`, `prototype` y `constructor`, y el primer segmento no puede empezar por `__`.

**`patch`:** `changes` es `{ ruta: valor }`. Devuelve las rutas que realmente cambiaron (los valores iguales se ignoran) y clona los valores recibidos. Opciones: `strict` (por defecto `true`: rechaza campos que el tipo no declara) y `label`. **No valida** tipos ni valores permitidos (opciones de un `select`, etc.): eso corresponde al plugin que llama.

**`insert`:** `nodes` es un nodo o un array de `{ type, data?, children?, …propiedades de GrapesJS }`. `data` mapea rutas a valores iniciales (`datastoreDefaults`; Ultimate Fields completa el resto con los valores por defecto del campo). Opciones: `at`, `strict`, `force` (insertar aunque el padre no sea *droppable*) y `label`. Devuelve los componentes creados. Las `section` se crean con `__temp-template-selected` para no mostrar el selector de plantillas.

**`remove`:** no elimina componentes con `removable: false`.

**Datastore compartido** (`share_datastore_with`, p. ej. `flipbox-front` / `flipbox-back`): `serialize` los marca con `sharesDatastoreWith` y `data: null`; `getData`, `getField` y `patch` sobre ellos operan sobre el componente que posee el datastore.

**Errores:** son `Error` con `code`: `invalid_component`, `invalid_argument`, `invalid_path`, `unknown_field`, `no_datastore`, `unknown_type`, `invalid_node`, `not_droppable`, `not_removable`, `async_callback`.

## 4. Transacciones y deshacer

```js
const api = editor.builderApi;

api.transaction( 'AI: traducir', () => {
	api.patch( heading, { 'heading.content': 'Choose your plan' } );
	api.insert( section, { type: 'text-editor', data: { content: '<p>…</p>' } } );
} ); // un Ctrl+Z revierte todo; Ctrl+Y lo reaplica
```

- Todo lo hecho dentro (parches, inserciones, eliminaciones y cambios nativos de GrapesJS) forma **un** paso del historial; `label` aparece en el panel *History*.
- Los componentes escritos se refrescan **una vez**, al terminar (canvas y panel de ajustes).
- Si `fn` lanza una excepción se revierte todo lo hecho, no queda entrada de rehacer y la excepción se relanza.
- `fn` debe ser **síncrono** (si devuelve una promesa se lanza `async_callback`). Las llamadas anidadas se unen a la transacción exterior.
- Fuera de una transacción, `patch`, `insert` y `remove` crean la suya (un paso).
- La API no guarda en base de datos: para persistir usa el flujo normal (`editor.runCommand( 'builder:save-editor' )`).
- El contador de cambios sin guardar es aproximado, igual que al editar a mano: tras deshacer puede no volver a 0.

`editor.datastoreUndo` es el mecanismo subyacente y se mantiene estable en la v1: `beginBatch( label )`, `endBatch()`, `cancelBatch()`, `isBatching()`, `resyncFields( compId, keys? )` y `refreshSettings( compId )`. Úsalo solo si necesitas agrupar cambios que no pasan por `builderApi`.

## 5. Ejemplo mínimo

```js
window.miPlugin = function ( editor ) {
	editor.Commands.add( 'mi-plugin:mayusculas', () => {
		const api = editor.builderApi;
		const target = api && api.getSelection();
		const data = target && api.getData( target );

		if ( data && typeof data.content === 'string' ) {
			api.patch( target, { content: data.content.toUpperCase() }, { label: 'Mayúsculas' } );
		}
	} );
};
```

## 6. Cambios internos que habilitan la API (mantenedores)

- **`gjs-datastore-undo.js`:** lotes con `magicFusionIndex` compartido; la fusión por tecleo (ventana de 1 s) no se mezcla con un lote ni con cambios de la API; la pausa del *tracking* usa un contador de referencias (antes, un deshacer agrupado dejaba el *tracking* desactivado para siempre); `resyncComplexFields` sincroniza la copia local de los campos `complex` tras undo/redo/`patch` (antes, editar otro campo después revertía el valor).
- **`gjs-extend-components.js`:** `applyDatastoreChange()` (lógica del manejador de cambios, reutilizada por `refresh()`), `editor.resolveDatastoreOwner()` y restauración del datastore al deshacer la eliminación de un componente (antes volvía sin datos).
- **`Ultimate_Builder.php`:** `deps`, `version`, `in_footer` y `css_url` por plugin, filtro `ultimate_builder.globals` y `EXTENSION_API_VERSION`.

## 7. Regresión recomendada tras tocar esta zona

1. Abrir el builder, editar en el panel de ajustes (varias pulsaciones seguidas = un paso), deshacer/rehacer, guardar y recargar.
2. Duplicar, eliminar y deshacer: el componente vuelve con sus datos.
3. `transaction` con parche + inserción: un Ctrl+Z lo revierte; un error dentro no deja rastro.
4. Componentes con datastore compartido (Flip Box).
5. Panel de ajustes abierto mientras se hace `patch`: el valor se actualiza sin deseleccionar y una edición posterior no revierte el cambio.
