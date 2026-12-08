# Propuesta de rediseño del front público — AlphaLatam

> **Estado:** propuesta, **sin ejecutar**. Nada de código fue modificado.
> **Fecha:** 2026-12-06
> **Ámbito:** solo el front público (home, artículo, blog/categoría, buscador, páginas legales, layout y footer).
> **Referencia formal:** <https://eastniuz.webflow.io/>
> **Idea fuerza:** pasar de un blog con tarjetas suaves a una **edición digital con la jerarquía de un periódico y el ritmo de una revista**.

---

## 0. Resumen en una frase

AlphaLatam debe leerse como una **publicación**, no como una app: papel cálido, tinta, reglas finas, un solo acento y titulares que mandan. La marca oscura del footer se conserva; lo que se retira es el ruido decorativo (sombras, pasteles, degradados, animaciones y "tarjetas dentro de tarjetas").

---

## 1. Diagnóstico: por qué hoy se siente "infantil"

No es un problema de gusto: son decisiones concretas de CSS y de estructura que, sumadas, producen un tono lúdico.

| Lo que se ve | Dónde está en el código | Efecto |
|---|---|---|
| Tarjetas con sombra suave y "salto" al pasar el mouse | `shadow-card`, `hover:shadow-lift`, `hover:-translate-y-0.5` en casi todas las tarjetas | Sensación de juguete / app, no de publicación |
| Etiquetas pastel por tipo | `bg-sky-100`, `bg-indigo-100`, `bg-rose-100` en badges | Paleta "caramelo"; además el color empieza a asociarse a ideología |
| Degradados decorativos | `bg-gradient-to-br from-brand-50...`, `block-navy`, placeholders con gradiente | Ruido visual; resta seriedad |
| Animaciones de entrada y paralaje | `.reveal`, `.parallax`, `#dossier-progress` ("Expediente") | Efecto de landing page, no de diario |
| Cabeceras de sección con fondo pastel y barra | `.seccion-empuje`, `.seccion-bg-celeste/lavanda/rosa` | 4 paletas distintas en una sola home |
| Todo es una tarjeta | home entera envuelta en `rounded-2xl border shadow-card` | No hay jerarquía: todo pesa lo mismo |
| Iconos y "Leer más →" repetidos | Lucide + `arrow-right` en cada tarjeta | Microcopy de producto, no de medio |
| Esquinas rectas por decreto | `border-radius: 0 !important` en `public.css` | El `!important` convive con `rounded-full` en píldoras: resultado incoherente y "parcheado" |
| Paleta sin acento editorial | azul Tailwind `#2563eb` + 4 familias pastel | Falta un color de marca periodístico; el azul compite con la paleta política |
| Jerarquía tipográfica plana | `text-2xl font-bold` para casi todas las secciones | Las secciones no se distinguen |

### Qué sí funciona y se conserva

- El **azul marino del footer** (`#101c46`): funciona como color institucional. Se mantiene y se profundiza.
- La mezcla **serif para titulares + sans para interfaz**: es la base correcta; se refina.
- La identidad de **periodismo de investigación**: el diseño nuevo la hace protagonista.
- El **modo oscuro**, las URLs limpias, el SEO/JSON-LD y los espacios publicitarios.
- La estructura de datos actual (`estelar`, noticias, opinión, investigaciones, redes, interés, encuesta/reto): **no exige cambios de base de datos**.

---

## 2. Lectura crítica de la referencia (EastNiuz)

### Lo que hace bien y sí tomamos

| Elemento | Cómo lo hace EastNiuz | Qué adoptamos |
|---|---|---|
| Papel | Fondo `#fcfcfa`, tinta `#1f1f1f` | Papel cálido + tinta casi negra |
| Acento | Naranja `#f24f18` + arena `#ffe8b2` | Un acento editorial contenido (ver §4.1) |
| Tipografía | **Satoshi** en titulares, **Inter** en texto | Grotesk de titulares (alternativa libre) + Inter + serif editorial |
| Cabecera de sección | Título + regla negra de 1px + "View More →" | Exactamente ese patrón |
| Home | Héroe grande + módulos asimétricos + listas | Héroe + secundarias + listas, no rejilla uniforme |
| Metadatos | Autor con avatar, fecha, categoría | Firma con avatar, fecha, tiempo de lectura |
| Publicidad | Bloques rotulados "Advertisement" | Slots rotulados "Publicidad", integrados |
| Ticker | "Breaking news" en una línea | Cinta de última hora opcional |

### Lo que **no** tomamos

- El naranja vivo tal cual: es comercial y, en política, demasiado "alarma".
- Las píldoras de categoría: preferimos **kicker** en mayúsculas sin fondo.
- El carrito, login de e-commerce y secciones de video/podcast que AlphaLatam no tiene.
- La acumulación de 10 categorías y 10 módulos: nuestra home debe tener **5–6 bloques fuertes**, no 10.
- El tono "generalista": AlphaLatam es **investigación + opinión + revista**, no un diario de todo.

---

## 3. Dirección propuesta: **"Edición Alpha"** (Papel y Tinta)

### Concepto

> **La autoridad del papel, la inmediatez del digital.**
> Una edición que se siente impresa en su jerarquía y digital en su navegación.

### Cinco principios

1. **Jerarquía antes que decoración.** El tamaño, el peso y el espacio dicen qué importa; no las sombras ni los colores.
2. **Reglas, no tarjetas.** Líneas de 1px, espacio en blanco y tipografía en lugar de contenedores con sombra.
3. **Un solo acento.** Tinta, papel y navy; un acento terracota para enlaces, kickers y estados. Nada más.
4. **El contenido manda.** Fotos grandes, firmas visibles, pies de foto, datos y documentos.
5. **Movimiento mínimo.** Lo justo para indicar interacción; se elimina el espectáculo.

### Personalidad

Rigurosa, adulta, latinoamericana, crítica y **no partidista**. La autoridad viene de la evidencia y del oficio, no del grito visual.

### 3.1 Cómo se expresa una identidad de izquierda sin sesgo visual

El carácter editorial se comunica por **qué se jerarquiza y cómo se trata**, no por colores de partido:

- **Investigación y datos** son el bloque premium (banda navy, tipografía serif, documentos).
- **Opinión** va claramente separada y firmada: el lector siempre sabe que es opinión.
- **Transparencia y correcciones** son un módulo visible, no una página escondida.
- **Fotografía documental** con pie y crédito; nada de banco de imágenes genérico.
- **Temas con peso**: poder, desigualdad, derechos humanos, trabajo, ambiente, género, lo público.
- **Neutralidad visual**: ningún color o símbolo partidista; todos los actores reciben el mismo tratamiento tipográfico.
- **Microcopy**: "poder", "ciudadanía", "derechos", "lo común", "evidencia"; nunca "ellos vs. nosotros".

---

## 4. Sistema visual

### 4.1 Paleta (tokens)

Se mantiene el navy exacto del footer. El acento pasa de azul Tailwind a **rojo óxido/terracota**: urgencia editorial sin código partidista.

| Token | Claro | Oscuro ("edición nocturna") | Uso |
|---|---|---|---|
| `--paper` | `#FBFAF6` | `#0E1116` | Fondo general |
| `--surface` | `#FFFFFF` | `#151A21` | Bloques elevados, cabecera |
| `--ink` | `#14161A` | `#F2F0EA` | Texto principal, titulares |
| `--ink-2` | `#3B3F46` | `#C9C6BE` | Bajadas, texto secundario |
| `--muted` | `#6E7278` | `#8B9099` | Metadatos, fechas |
| `--rule` | `#E4E0D7` | `#2A2F37` | Reglas de 1px |
| `--rule-strong` | `#14161A` | `#F2F0EA` | Regla de sección / banda |
| `--navy-900` | `#101C46` | `#101C46` | Footer, banda de investigación |
| `--navy-950` | `#0A1330` | `#0A1330` | Profundidad del footer |
| `--accent` | `#B23A2A` | `#E0604C` | Kickers, enlaces, activo, subrayados |
| `--accent-ink` | `#7E271C` | `#F08A78` | Hover/pressed |
| `--sand` | `#F1E6CF` | `#3A3325` | Destacados suaves, "datos" |
| `--success` | `#2F6B4F` | `#7FC2A0` | Confirmaciones |
| `--alert` | `#B23A2A` | `#E0604C` | Errores/alertas |

**Contraste:** tinta sobre papel ≈ 16:1; acento sobre papel ≈ 6.2:1; blanco sobre navy ≈ 15:1. Todos cumplen AA.

### 4.2 Tipografía

| Rol | Fuente | Por qué |
|---|---|---|
| Titulares / display | **Archivo** (Google Fonts, libre) | Grotesk con la fuerza de Satoshi, pero con licencia abierta |
| Texto / interfaz | **Inter** (ya en uso) | Legibilidad en pantalla, metadatos, navegación |
| Cuerpo editorial / opinión / citas | **Source Serif 4** (Google Fonts, libre) | Da la textura de revista/periódico y calidez humana |

> *Satoshi es de pago para uso comercial; por eso se propone Archivo. Si ya se licencia Satoshi, se puede usar sin cambiar el resto del sistema.*

**Escala (escritorio / móvil):**

| Rol | Escritorio | Móvil | Peso | Interlínea |
|---|---|---|---|---|
| Display (héroe) | 64 px | 38 px | 700 | 1.02–1.05 |
| H1 artículo | 44 px | 32 px | 700 | 1.08 |
| H2 sección | 32 px | 26 px | 700 | 1.12 |
| H3 tarjeta | 24 px | 21 px | 600 | 1.2 |
| Bajada / deck | 20 px | 18 px | 400 | 1.45 |
| Cuerpo | 18 px | 17 px | 400 | 1.67 |
| Cuerpo serif (artículo) | 19–20 px | 18 px | 400 | 1.7 |
| Metadatos | 13 px | 12 px | 500 | 1.4 |
| Kicker | 12 px | 11 px | 700 | 1.2, mayúsculas, tracking .14em |

**Reglas:** medida de lectura 68–72 caracteres (≈ 680–720 px); nada de mayúsculas en textos largos; cifras tabulares en datos.

### 4.3 Rejilla, espacio y forma

- Contenedor **1240–1280 px**, 12 columnas, gutter 24/32 px, base de 8 px.
- **Radio 0** en todo (se mantiene la estética recta, pero se elimina el `!important` y se usan utilidades `rounded-none`).
- **Sombras:** solo en cabecera fija y menús desplegables. Ninguna tarjeta con sombra.
- **Bordes:** reglas de 1px `--rule`; 2px de tinta para la banda de investigación y las cabeceras de sección.
- **Imágenes:** 3:2 (tarjetas), 16:9 (héroe/artículo), 4:5 (retratos de opinión). Siempre con pie y crédito.
- **Aire:** 64–96 px entre secciones en escritorio; 40–48 px en móvil.

### 4.4 Componentes (especificación)

| Componente | Especificación |
|---|---|
| **Masthead** | Wordmark + fecha/edición + buscador; fondo `--surface`, regla inferior |
| **Barra de secciones** | Texto en Inter 13 px, mayúsculas suaves; activo con subrayado de acento |
| **Cinta de última hora** | Fondo `--sand`, etiqueta "ÚLTIMA HORA" en acento, texto en una línea |
| **Kicker** | 12 px, 700, mayúsculas, tracking .14em, color acento |
| **Titular** | Archivo, 700, tracking −0.02em; hover = subrayado fino, sin color |
| **Deck** | Source Serif 4, 20 px, `--ink-2`, máx. 2–3 líneas |
| **Firma** | Avatar 28 px, nombre, cargo, fecha, tiempo de lectura |
| **Cabecera de sección** | Título + regla de 1px + "Ver todo →" a la derecha |
| **Nota principal** | Imagen 16:9 + titular grande + deck + firma; ocupa 8 columnas |
| **Nota estándar** | Imagen 3:2 + kicker + titular + firma; sin borde ni sombra |
| **Fila de lista** | Sin imagen o miniatura 96 px + kicker + titular + meta; separadas por reglas |
| **Lo más leído** | Lista numerada 01–05, tinta, regla entre ítems |
| **Opinión** | Retrato 4:5 + titular en serif + autor; fondo `--surface` |
| **Investigación** | Banda `--navy-900`, texto claro, regla 2px, etiqueta "Expediente" |
| **Publicidad** | Slot rotulado "Publicidad", borde 1px, sin sombra |
| **Boletín** | Bloque de una línea, input con regla inferior, botón texto + flecha |
| **Paginación** | Números y flechas como texto, activo subrayado; sin cajas |
| **Footer** | Navy `#101C46`; wordmark, misión, columnas, boletín, redes como texto |

**Interacción:** subrayado de enlace, zoom de imagen 1.02 (150 ms), cambio de opacidad. **Sin** `translate-y`, **sin** sombras nuevas, **sin** animaciones de entrada.

---

## 5. Página por página

### 5.1 Home

**Escritorio**

```text
┌──────────────────────────────────────────────────────────────┐
│  AlphaLatam            Sábado 6 dic 2026        Buscar  ☰    │  masthead
├──────────────────────────────────────────────────────────────┤
│  NOTICIAS   OPINIÓN   INVESTIGACIONES   DATOS   CULTURA       │  nav
├──────────────────────────────────────────────────────────────┤
│  ● ÚLTIMA HORA  Título de la noticia en una línea →          │  ticker
├──────────────────────────────────────────────────────────────┤
│  ┌───────────────────────────────┐  ┌──────────────────────┐ │
│  │                               │  │ KICKER               │ │
│  │        IMAGEN 16:9            │  │ Titular secundario   │ │
│  │                               │  │ ─────────────────    │ │
│  ├───────────────────────────────┤  │ KICKER               │ │
│  │ INVESTIGACIÓN                 │  │ Titular secundario   │ │
│  │ Titular principal grande      │  │ ─────────────────    │ │
│  │ Deck / sumario                │  │ KICKER               │ │
│  │ Por Autor · 6 dic · 8 min     │  │ Titular secundario   │ │
│  └───────────────────────────────┘  └──────────────────────┘ │
├──────────────────────────────────────────────────────────────┤
│  Últimas noticias                              Ver todas →   │
│  ──────────────────────────────────────────────────────────  │
│  ┌────────────┐ ┌────────────┐ ┌────────────┐   ┌─────────┐  │
│  │ img 3:2    │ │ img 3:2    │ │ img 3:2    │   │ LO MÁS  │  │
│  │ kicker     │ │ kicker     │ │ kicker     │   │ LEÍDO   │  │
│  │ titular    │ │ titular    │ │ titular    │   │ 01 ...  │  │
│  │ autor·fecha│ │ autor·fecha│ │ autor·fecha│   │ 02 ...  │  │
│  └────────────┘ └────────────┘ └────────────┘   └─────────┘  │
├──────────────────────────────────────────────────────────────┤
│ ██████████████████ INVESTIGACIONES (banda navy) ████████████ │
│  Expedientes · datos · documentos          Ver todas →       │
│  ┌────────────┐ ┌────────────┐ ┌────────────┐                │
│  │ img        │ │ img        │ │ img        │                │
│  │ titular    │ │ titular    │ │ titular    │                │
│  └────────────┘ └────────────┘ └────────────┘                │
├──────────────────────────────────────────────────────────────┤
│  Opinión                                       Ver todas →   │
│  ──────────────────────────────────────────────────────────  │
│  ┌──────┐ ┌────────────────────┐  ┌──────┐ ┌──────────────┐  │
│  │foto  │ │ Titular de opinión │  │foto  │ │ Titular      │  │
│  │      │ │ Por Nombre         │  │      │ │ Por Nombre   │  │
│  └──────┘ └────────────────────┘  └──────┘ └──────────────┘  │
├──────────────────────────────────────────────────────────────┤
│  Radar / Redes            Participa (encuesta / reto)        │
├──────────────────────────────────────────────────────────────┤
│  Boletín: una selección diaria, sin ruido. [ correo ] [→]    │
├──────────────────────────────────────────────────────────────┤
│  ██████████████████████ FOOTER NAVY ████████████████████████ │
└──────────────────────────────────────────────────────────────┘
```

**Móvil (orden):** masthead compacto → menú → cinta → nota principal (imagen full-bleed) → 2 secundarias en lista → últimas noticias en lista → investigaciones (banda) → opinión (lista con retratos) → radar → participa → boletín → footer.

**Mapeo con los datos actuales (sin cambios de BD):**

| Bloque | Variable actual | Uso propuesto |
|---|---|---|
| Nota principal | `$estelar` | Héroe 8 columnas + secundarias |
| Últimas noticias | `$noticiasRecientes` (11) | 1 destacada + 3 tarjetas + lista |
| Lo más leído / selección | `$interesRecientes` (3) | Columna "Selección editorial" (o "Lo más leído" si luego se agrega `vistas`) |
| Investigaciones | `$investigacionesRecientes` (10) | Banda navy, 3 + lista |
| Opinión | `$opinionRecientes` (12) | Módulo con retratos y firmas |
| Radar / Redes | `$redesSocialesRecientes` (6) | Bloque compacto, de-emfatizado, sin rosa |
| Participa | `$encuesta`, `$reto` | Módulo sobrio, sin tarjetas redondeadas |

> **Nota:** "Lo más leído" real requiere una columna de vistas o un contador; hoy no existe. Se propone usar `interesRecientes` como "Selección editorial" y dejar "Lo más leído" como fase 2 si se agrega métrica.

### 5.2 Artículo

```text
┌──────────────────────────────────────────────────────────────┐
│ masthead / nav                                               │
├──────────────────────────────────────────────────────────────┤
│  Inicio / Blog / Investigación                               │  breadcrumb
│                                                              │
│  INVESTIGACIÓN · CORRUPCIÓN                                  │  kicker
│  Titular largo del artículo en dos o tres líneas             │  h1
│  Deck: una frase que amplía el titular, en serif.            │  deck
│  ┌──┐ Por Nombre Apellido · 6 dic 2026 · 9 min de lectura    │  byline
│  └──┘                                                        │
│                                                              │
│  ┌────────────────────────────────────────────────────────┐  │
│  │                 IMAGEN PRINCIPAL 16:9                  │  │
│  └────────────────────────────────────────────────────────┘  │
│  Pie de foto. Crédito: Nombre / AlphaLatam                   │  caption
│                                                              │
│         ┌──────────────────────────────┐                     │
│         │  Cuerpo en serif, 68–70ch    │   Compartir         │
│         │  Párrafos, citas, datos...   │   ─────────         │
│         │  ┌────────────────────────┐  │   X  Facebook       │
│         │  │ Cita destacada         │  │   WhatsApp          │
│         │  └────────────────────────┘  │   Copiar enlace     │
│         └──────────────────────────────┘                     │
│                                                              │
│  Etiquetas: corrupción · contratos · Colombia                │
│  ──────────────────────────────────────────────────────────  │
│  Autor (foto) Nombre · cargo · bio · [ver más]               │
│  ──────────────────────────────────────────────────────────  │
│  Relacionados                                                │
│  Titular relacionado 1                            fecha      │
│  Titular relacionado 2                            fecha      │
│  Titular relacionado 3                            fecha      │
└──────────────────────────────────────────────────────────────┘
```

**Cambios clave respecto a hoy:**
- La cabecera del artículo deja de ser un bloque navy y pasa a **papel**: kicker, titular y deck sobre fondo claro. El navy se reserva para investigación y footer.
- Se elimina `rounded-2xl shadow-2xl` de la imagen principal: imagen limpia, con pie y crédito.
- El cuerpo pasa a **Source Serif 4**, 19–20 px, medida 68–70 caracteres.
- La firma sube al inicio (avatar, nombre, cargo, fecha, tiempo de lectura).
- Compartir se vuelve una **rail lateral sobria** en escritorio y una fila en móvil.
- Se conserva el script de embeds (`data-embed-content`) y el JSON-LD; se añade `author`, `dateModified` y `articleSection`.

### 5.3 Blog / categoría

```text
┌──────────────────────────────────────────────────────────────┐
│ masthead / nav                                               │
├──────────────────────────────────────────────────────────────┤
│  Blog                                                        │
│  Todas · Noticias · Opinión · Investigaciones · Radar        │  tabs subrayados
│  111 artículos                                               │
├──────────────────────────────────────────────────────────────┤
│  ┌───────────────────────────────┐  ┌──────────────────────┐ │
│  │  Lead story (imagen 3:2)      │  │  Titular fila 2      │ │
│  │  Titular + deck               │  │  ──────────────────  │ │
│  │  Por autor · fecha            │  │  Titular fila 3      │ │
│  └───────────────────────────────┘  │  ──────────────────  │ │
│                                     │  Titular fila 4      │ │
│                                     └──────────────────────┘ │
│  ──────────────────────────────────────────────────────────  │
│  Titular fila 5 · kicker · autor · fecha                     │
│  ──────────────────────────────────────────────────────────  │
│  Titular fila 6 · kicker · autor · fecha                     │
│  ...                                                          │
│  « 1 2 3 ... »                                                │
└──────────────────────────────────────────────────────────────┘
```

- Los filtros dejan de ser píldoras y pasan a **tabs con subrayado**.
- La primera nota se trata como **lead** (grande) y el resto como **filas de lista**; en categorías con muchas imágenes se puede alternar a rejilla de 3.
- Paginación plana, sin cajas.

### 5.4 Buscador

- Cabecera en papel (no navy), título "Buscar" y campo con **regla inferior** + botón de texto.
- Resultados como **filas** con kicker, titular, fecha y tipo; sin tarjetas.
- Estado vacío discreto, con sugerencias de temas.

### 5.5 Páginas legales y "Quiénes somos"

- Layout editorial: medida de lectura, Source Serif 4, reglas de sección, "Última actualización".
- "Quiénes somos": misión, equipo, metodología y correcciones como bloques con reglas.
- "Transparencia": tabla de financiación, política de correcciones y contacto.

### 5.6 Footer (se conserva el navy)

```text
┌──────────────────────────────────────────────────────────────┐
│  ██ NAVY #101C46 ██████████████████████████████████████████  │
│                                                              │
│  AlphaLatam                    SECCIONES      LEGAL           │
│  Periodismo de investigación   Noticias       Quiénes somos   │
│  y datos para la ciudadanía.   Opinión        Política editorial
│  [boletín: correo →]           Investigaciones Transparencia  │
│                                Radar          Correcciones    │
│                                                              │
│  ──────────────────────────────────────────────────────────  │
│  © 2026 AlphaLatam · X · Facebook · YouTube · RSS            │
└──────────────────────────────────────────────────────────────┘
```

- Se mantiene `#101C46` y se añade una regla superior de 2px en acento.
- Los iconos sociales redondeados pasan a **enlaces de texto**.
- Se agrega "Política de correcciones" y "Metodología" como enlaces de primer nivel.

---

## 6. Modo oscuro: "Edición nocturna"

- No es un invertido: es una edición propia.
- Fondo `#0E1116`, superficie `#151A21`, tinta `#F2F0EA`, reglas `#2A2F37`, acento `#E0604C`.
- Imágenes con un leve `brightness(0.92)` para no deslumbrar; sin filtros agresivos.
- El navy del footer se mantiene; se separa del fondo con una regla de 1px.
- Se conserva el toggle actual y `color-scheme: dark`.

---

## 7. Movimiento e interacción

| Hoy | Propuesta |
|---|---|
| `.reveal` con retardo escalonado | Eliminado |
| `.parallax` en la nota estelar | Eliminado |
| `#dossier-progress` ("Expediente") | Eliminado; opcional: barra de lectura fina en artículo |
| `hover:-translate-y-0.5` + sombra | Eliminado; solo subrayado y color |
| Degradados en hover | Eliminados |
| Zoom de imagen | Se conserva, sutil (1.02, 150 ms) |
| Menú móvil | Se conserva |
| Scroll suave | Se conserva |

Todo respeta `prefers-reduced-motion`.

---

## 8. Accesibilidad, SEO y rendimiento

- **Contraste AA** en texto, metadatos y botones; foco visible con anillo de 2px.
- HTML semántico: `header`, `nav`, `main`, `article`, `section`, `footer`; un solo `h1` por página.
- Imágenes con `alt`, `width/height` y `aspect-ratio` para evitar CLS; pies de foto y créditos.
- Fuentes: self-host o Google Fonts con `preload` y `display: swap`; subset latino.
- Publicidad: slots con altura reservada para no romper el layout.
- SEO: se conservan canonical, `sitemap`, `robots`, JSON-LD y breadcrumbs; se enriquece JSON-LD del artículo (`author`, `dateModified`, `articleSection`).
- Rendimiento: CSS compilado y minificado; sin JS de animación en home; imágenes `loading="lazy"` salvo la principal (`fetchpriority="high"`).

---

## 9. Plan de ejecución

### Fases

| Fase | Entregable | Archivos principales | Estimación |
|---|---|---|---|
| **0. Tokens y base** | Colores, fuentes, escala, reglas, utilidades | `tailwind.config.js`, `assets/css/tailwind-public-source.css`, `assets/css/public.css`, `templates/layouts/public.php` | 0.5–1 día |
| **1. Layout** | Masthead, nav, ticker, footer, modo oscuro | `templates/layouts/public.php`, `templates/partials/*` | 1 día |
| **2. Home** | Nueva home editorial | `templates/public/home.php` | 1.5–2 días |
| **3. Artículo** | Cabecera, cuerpo serif, firma, relacionados | `templates/public/blog/show.php` | 1.5–2 días |
| **4. Blog / buscar / legales** | Listados y páginas editoriales | `templates/public/blog/index.php`, `buscar/index.php`, `paginas/*.php`, `denuncias/index.php` | 1.5–2 días |
| **5. QA** | Móvil, dark mode, accesibilidad, rendimiento, ads | Todos | 1 día |

**Total estimado:** 6–9 días de trabajo efectivo.

### Archivos que se tocarían

- `tailwind.config.js` — paleta, fuentes, sombras, radios.
- `assets/css/tailwind-public-source.css` — tipografía base y componentes (`.kicker`, `.rule`, `.measure`, `.lead`, etc.).
- `assets/css/public.css` — reescritura del contenido editorial; retirar `border-radius: 0 !important`, `.reveal`, `.parallax`, `.seccion-empuje`, `#dossier-progress`; conservar embeds y tweets.
- `assets/css/tailwind-public.css` — reconstruido con `npm run build:public`.
- `templates/layouts/public.php` — masthead, nav, footer, fuentes; quitar JS de reveal/parallax/dossier.
- `templates/public/home.php` — reescritura de bloques; conservar la lógica de encuesta/reto.
- `templates/public/blog/index.php` — tabs y listado.
- `templates/public/blog/show.php` — shell del artículo; conservar script de embeds.
- `templates/public/buscar/index.php` — buscador y resultados.
- `templates/public/paginas/*.php` — envoltorios editoriales.
- `templates/public/denuncias/index.php` — adaptar al nuevo sistema.
- `templates/partials/breadcrumbs.php`, `seo-meta.php` — ajustes menores.
- **No se toca:** `src/` (salvo un cambio opcional en `HomeController` para "Lo más leído"), base de datos, admin, rutas, `.env`, publicidad/analytics.

### Build y despliegue

```bash
npm run build:public
# subir assets/css/tailwind-public.css, assets/css/public.css y templates/
# limpiar storage/cache y subir el ?v= del layout
```

### Estrategia y rollback

- Trabajar en una rama `design/front-editorial`; no tocar `main` hasta aprobar.
- Desplegar primero en el dominio nuevo, verificar y luego dar por buena.
- Rollback: `git revert` del commit de diseño o restaurar las plantillas anteriores; el backend no cambia.

### Riesgos

- Reescritura grande de plantillas: hay que probar todos los estados (sin imagen, con video, con embed, sin autor).
- Publicidad: los slots deben reservar altura para no romper el layout.
- Modo oscuro: revisar contraste en todas las combinaciones.
- SEO: no alterar la jerarquía de encabezados ni las URLs.

---

## 10. Qué NO cambia

- Backend, base de datos, rutas, autenticación y panel admin.
- Contenido, artículos, imágenes y categorías.
- URLs, canonical, sitemap, robots, JSON-LD (se enriquece, no se reemplaza).
- Publicidad y analítica (se reubican visualmente, no se eliminan).

---

## 11. Decisiones que necesito de ti

1. **Acento:** rojo óxido `#B23A2A` (recomendado) · solo navy · mostaza `#C08A2E`.
2. **Serif del cuerpo:** Source Serif 4 (recomendado) · mantener Merriweather.
3. **Alcance:** rediseño completo · o **fase 1** (layout + home + artículo) y luego el resto.
4. **Modo oscuro:** conservarlo y refinarlo (recomendado) · retirarlo.
5. **Sección "Redes Sociales":** reconvertirla en "Radar" (recomendado) · retirarla.
6. **Encuesta/reto:** conservarlos en un módulo "Participa" sobrio (recomendado) · retirarlos.
7. **Publicidad:** conservar slots (recomendado) · retirar.
8. **Antes de ejecutar:** ¿quieres que prepare una **maqueta estática de una sola página** (home) para validar el tono, o prefieres que pase directo a la fase 1?

---

## 12. Anexo: mapa rápido de cambios

| Hoy | Propuesta |
|---|---|
| `rounded-2xl` + `shadow-card` + `hover:-translate-y-0.5` | `rounded-none` + borde 1px + hover de subrayado |
| Badge pastel `bg-sky-100` / `bg-indigo-100` / `bg-rose-100` | Kicker en mayúsculas con color acento (sin fondo) |
| `bg-gradient-to-br from-brand-50...` | Fondo `--surface` o `--paper` |
| `.seccion-empuje` sticky con fondo pastel | Cabecera de sección con regla de 1px |
| `.reveal` / `.parallax` / `#dossier-progress` | Sin animaciones de entrada |
| `text-2xl font-bold` igual en todas las secciones | Escala H1/H2/H3 diferenciada |
| `rounded-full` en buscador, botones y píldoras | Recto, bordes 1px, botón de texto |
| Azul Tailwind `#2563eb` como acento | Terracota `#B23A2A` |
| Footer navy `#101c46` | Se conserva `#101c46` + regla de acento |
| Merriweather en todo el cuerpo | Archivo (titulares) + Inter (UI) + Source Serif 4 (cuerpo) |

---

> **Siguiente paso sugerido:** validar las 8 decisiones de §11. Con eso, ejecuto la fase 0–1 en una rama y te muestro la home antes de tocar el resto.
