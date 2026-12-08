# Template front — Edición Alpha

Maqueta estática de la portada pública de AlphaLatam. **No está conectada al hosting ni al repositorio de producción**: es un archivo local para revisar el diseño antes de implementarlo.

## Cómo verlo

Abrir `index.html` en el navegador (doble clic). No requiere servidor.

## Estructura

```
template-front/
├─ index.html
├─ README.md
└─ assets/
   ├─ css/style.css   Sistema visual completo (tokens, componentes, responsive)
   ├─ js/app.js       Menú móvil, logo compacto al hacer scroll, fecha de portada, demo de boletín y año del footer
   └─ img/            Fotos de relleno descargadas (no se usan en el HTML actual)
```

## Secciones de la portada

1. **Artículos de interés** — tres notas en fila con miniatura pequeña (89 × 55) y titular a dos líneas, como en el sitio actual.
2. **Destacados** — dos tarjetas lado a lado al 60 % y 40 % desde escritorio hasta tablet (≥821 px). En móvil (≤820 px) cada una ocupa todo el ancho y se apila. En ambas el antetítulo y el titular van arriba, después la imagen y debajo la entradilla y la firma o fecha.
3. **Últimas noticias** — nota principal más ancha, dos notas apiladas a su derecha y cuatro tarjetas en dos filas de dos (2 × 2). Misma jerarquía que la portada actual.
4. **Lo más leído** — ranking 01–05 en la columna derecha, junto a Últimas noticias, con miniatura a la izquierda y descripción debajo del titular.
5. **Selección editorial** — análisis principal + tres apilados + cuatro reseñas, con la distribución de la sección de opinión del sitio actual.
6. **Redes sociales** — seis piezas en rejilla de tres columnas, como la sección de redes del sitio actual.
7. **Artículos de investigación** — banda navy con seis expedientes en rejilla de tres columnas.
8. **Suscripción** — título editorial, llamado a la acción y formulario de correo.

En ≤1100 px, Lo más leído pasa debajo de Últimas noticias; en ≤820 px todas las rejillas se apilan y las tarjetas ocupan el 100 % del ancho.

## Cabecera

- **Barra navy pegajosa** (`#101C46`) con iconos de redes (X, Facebook, Instagram, YouTube, TikTok, RSS), búsqueda, ingreso y suscripción.
- **Fila de portada**: a la izquierda la fecha (`Día, Mes N, Año`) con la etiqueta "Edición Digital"; al centro el logo; a la derecha dos listas verticales:

  | Clima | Mercados |
  |---|---|
  | Bogotá · 19 °C | WTI · US$ 71,32 (+0,8 %) |
  | Medellín · 24 °C | USD/COP · $ 4.012 (−0,3 %) |
  | Cali · 26 °C | |
  | Cartagena · 30 °C | |

  Los valores son estáticos de demostración; en producción se alimentan de una API.
- **Menú de categorías pegajoso** justo debajo de la barra navy. Las categorías actuales son de ejemplo: en el despliegue real deben ordenarse por volumen de contenido.
- **Al hacer scroll**, cuando el logo grande del masthead sale de pantalla, el menú muestra un logo compacto a la izquierda, empuja las categorías a la derecha y las comprime; en pantallas medianas oculta las categorías secundarias para que **nunca aparezca scroll horizontal**.

Además: cinta de última hora, boletín y footer navy `#101C46`.

## Marcadores de imagen

El template no usa fotos: cada hueco es un bloque rayado con la proporción y las medidas recomendadas (por ejemplo `16:9 · 1600 × 900 px`). Para el sitio final se reemplaza cada

```html
<a class="media ph" href="...">…</a>
```

por

```html
<a class="media" href="...">
  <img src="…" alt="…" width="1600" height="900" loading="lazy" decoding="async">
</a>
```

Las proporciones están fijadas en el CSS (`.hero-main .media`, `.hero-second .media`, `.latest-feature .media`, `.latest-mini .media`, `.latest-card .media`, `.mread-thumb`, `.ed-split .media`, `.ed-mini .media`, `.ed-small .media`, `.soc .media`, `.inv .media`), así que la imagen se recorta sola con `object-fit:cover`.

## Tokens principales

Solo versión clara. No hay modo oscuro ni selector de tema.

| Token | Valor | Uso |
|---|---|---|
| `--paper` | `#F5F7FA` | Fondo general |
| `--surface` / `--sand` | `#E8EEF5` | Recuadros y fondos secundarios |
| `--ink` | `#222B38` | Texto principal |
| `--ink-2` / `--muted` | `#4C5A6B` | Texto secundario y fechas |
| `--rule` | `#D9E1EA` | Reglas y bordes de 1 px |
| `--navy` / `--rule-strong` | `#101C46` | Titulares, pie de página y barra superior |
| `--accent` | `#235A78` | Enlaces y acentos |
| `--accent-ink` | `#1A4459` | Acento en estado activo |

Tipografías: **Archivo** (titulares), **Source Serif 4** (entradillas y cuerpo editorial), **Inter** (interfaz y metadatos), vía Google Fonts.

## Notas

- El contenido es de ejemplo y se basa en notas reales publicadas para que las jerarquías y los largos de texto sean creíbles.
- Los enlaces apuntan a `#`: se conectarán a las rutas reales al implementar.
- Los formularios de búsqueda y boletín son demostrativos; el de boletín muestra un aviso al enviarse.
- El menú móvil funciona y la fecha se genera con `Intl.DateTimeFormat`; si falla, queda la fecha estática del HTML.
