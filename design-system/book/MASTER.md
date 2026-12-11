# Sistema de diseño de B.O.O.K.

Basado en las búsquedas de `ui-ux-pro-max` (paleta «Book & Reading Tracker» y tipografía
«Magazine Style»), ajustado a la identidad que ya tenía la animación de bienvenida. Se descartó la
propuesta automática verde y «Vibrant & Block-based» por no corresponder a una librería.

| Uso | Valor |
|---|---|
| Fondo papel | `#fbf6ec` (`papel`) |
| Tinta (títulos) | `#2b1a2e` (`tinta`) |
| Acción principal | `amber-700` / `amber-800` |
| Acento decorativo (no para texto pequeño) | `#e4572e` (`coral`) |
| Neutros | escala `stone` |
| Títulos | Libre Bodoni (`font-display`) |
| Texto e interfaz | Public Sans (`font-sans`) |

Reglas: contraste de texto 4.5:1, foco visible, controles de al menos 40 px, transiciones de
150–300 ms que se anulan con «reducir movimiento», sin emojis como iconos.

## Componentes de la tienda

- **Iconos:** Heroicons de contorno (`blade-ui-kit/blade-heroicons`, `<x-heroicon-o-…>`). Todo botón de
  solo icono lleva texto `sr-only`. Clases: `boton-icono`, `enlace-nav`, `insignia`.
- **Portada** (`components/portada`): proporción 3:4, se acerca al pasar el cursor dentro de un `group`.
- **Insignias:** Nuevo (hasta 4 libros del último mes), Disponible, Digital, Agotado.
- **Panel del carrito:** `<dialog class="cajon">` desde la derecha; se cierra con Escape, la X o el
  fondo. El contenido lo dibuja el servidor (`tienda/_minicarrito`) y `js/minicarrito.js` lo refresca.
