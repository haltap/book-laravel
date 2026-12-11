# Sistema de diseño de B.O.O.K.

Identidad orgánica, cálida y editorial. La paleta la definió el autor del proyecto; los tonos
oscuros se agregaron para cumplir contraste. Los valores viven en `resources/css/app.css`.

| Uso | Valor | Clase | Contraste |
|---|---|---|---|
| Fondo crema | `#FAF8F2` | `papel` | — |
| Títulos y texto fuerte | `#1F3A26` | `tinta` / `bosque-900` | 11.7:1 (AAA) |
| Botón principal y enlaces | `#386641` (hover `#2C5134`) | `bosque-700` | 6.3–6.7:1 (AA) |
| Iconos, bordes, foco | `#6A994E` | `bosque-500` | 3.2:1, **no usar en texto pequeño** |
| Acento activo, contador | `#A7C957` (texto `#1F3A26`) | `bosque-300` | 6.6:1 |
| Fondos suaves e insignias | `#DCE8B4` (texto `#386641`) | `bosque-100` | 5.2:1 |
| Detalles decorativos | `#B08968` | `tierra` | 3.2:1, **no usar en texto** |
| Precios y texto cálido | `#7D5A3C` | `tierra-oscura` | 6.2:1 |

Títulos en Libre Bodoni (`font-display`) y texto en Public Sans (`font-sans`).

Reglas: contraste de texto 4.5:1, foco visible, controles de al menos 40 px, transiciones de
150–300 ms que se anulan con «reducir movimiento», sin emojis como iconos.

## Componentes de la tienda

- **Iconos:** Heroicons de contorno (`blade-ui-kit/blade-heroicons`, `<x-heroicon-o-…>`). Todo botón de
  solo icono lleva texto `sr-only`. Clases: `boton-icono`, `enlace-nav`, `insignia`.
- **Portada** (`components/portada`): proporción 3:4, se acerca al pasar el cursor dentro de un `group`.
- **Insignias:** Nuevo (hasta 4 libros del último mes), Disponible, Digital, Agotado.
- **Panel del carrito:** `<dialog class="cajon">` desde la derecha; se cierra con Escape, la X o el
  fondo. El contenido lo dibuja el servidor (`tienda/_minicarrito`) y `js/minicarrito.js` lo refresca.
- **Formato:** insignia salvia «Físico» y con borde tierra «Digital».
- **Lector** (`.lector`): barra superior, hoja centrada y pie con anterior y siguiente; tema claro
  (crema) u oscuro (bosque).
