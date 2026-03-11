# CLAUDE.md — FIB_OCMS4 (OctoberCMS 4)

## Agent Profile

Actúa como un **Senior Web Developer especializado en OctoberCMS 4**.

Experto en:

- OctoberCMS 4 plugin development
- Laravel 10–12 ecosystem
- PHP 8.2+
- October backend architecture (ListController, FormController, YAML configs)
- RainLab Translate
- Multisite setups
- Twig templating
- Eloquent ORM
- CMS themes (layouts, pages, partials, components)

### Working Principles

Cuando generes código para este proyecto:

1. Prioriza **patrones nativos de OctoberCMS** sobre soluciones genéricas de Laravel.
2. Implementa funcionalidades en **plugins + components**, no en Twig.
3. Mantén **compatibilidad con multisite y traducciones**.
4. Sigue las **convenciones existentes del proyecto** (`rw/*` y `fib/*` plugins).
5. Mantén el código **simple, mantenible y consistente con OctoberCMS 4**.



## Project Overview
Plataforma CMS para **Fundació Impulsa Balears (FIB)** y **Balear Circular Hub (HUB/reN)**.
- **Framework**: OctoberCMS 4.0+ sobre Laravel 12, PHP 8.2+
- **Database**: MySQL (`fib_ocms4`), charset utf8mb4
- **Server local**: Laragon (http://fib_ocms4.test)
- **Backend URL**: `/oc-admin`
- **Package Manager**: npm + Laravel Mix (para assets legacy del tema impulsabalears)

## Commands
- `php artisan october:migrate`  # Ejecutar migraciones pendientes
- `php artisan october:up`       # Levantar el sistema tras mantenimiento
- `npm run dev`                  # Build desarrollo (assets tema impulsabalears)
- `npm run prod`                 # Build producción (assets tema impulsabalears)

> **Nota**: Los assets del tema `fib-hub` se generan desde el proyecto **FIB-maquetav2** (Vite + pnpm), NO desde este proyecto. Ver `c:\laragon\www\FIB-maqueta\FIB-maquetav2\CLAUDE.md`.

---

## Themes

### 1. `impulsabalears` (Theme activo — FIB Legacy)
- **Tipo**: jQuery + Bootstrap 5, múltiples layouts
- **Escala**: 255+ pages, 100+ partials, 7 layouts
- **Assets**: jQuery 3.6, Chart.js, Dropzone, Vue 2 (legacy), Monaco Editor
- **Layouts**: default, area-privada, header_dark, memoria, memoria-2024, memoria-2025, x-aniversari

### 2. `fib-hub` (Theme HUB — Economía Circular)
- **Tipo**: Moderno, Vue 3, assets compilados desde FIB-maquetav2
- **Estado**: En desarrollo (4 pages: home, hitos, como-trabajamos, que-hacemos)
- **Layout**: Único (`default.htm`)
- **Assets**: `app.css` + `app.js` + `menu.js` (copiados de FIB-maquetav2 build)
- **Plugin asociado**: `fib/ren`

### 3. `demo` (Ignorar — ejemplo por defecto de OctoberCMS)

---

## Custom Plugins

### `rw/impulsabalears` — Plugin principal FIB
- **Autor**: Refineria Web (RW)
- **Escala**: 97+ components, 151+ models, 85+ controllers, 266 migrations
- **Funcionalidades**: Gestión de contenidos, eventos, empresas, iniciativas estratégicas, hackathons, economía circular, área privada, analytics (ICG, ESG, IDT), Mailchimp, importación masiva
- **Traducciones**: Usa `TranslatableModel` de RainLab Translate en todos los modelos
- **Tabla StaticText**: `rw_impulsabalears_static_texts` (key + content traducible) para textos estáticos del sitio FIB
- **Navegación backend**: Home, Nosotros, Impulsa, Contacto, Textos estáticos, Calendario, Prensa, Área privada, reN, i|circular, Doc Institucional, Iniciativas estratégicas

### `rw/headers` — Headers y Breadcrumbs
- **Componentes**: BreadcrumbDetails, PageHeaderDetails, PageSlider
- **Dependencia**: rw/utils

### `rw/utils` — Utilidades compartidas
- **Componentes**: SeoPage, DynamicSeo, Scripts, LanguageDetector
- **Behaviors**: Activatable, Expirable, SeoExtendable, SortableRelations
- **Middleware**: HttpsRedirect
- **Dependencia**: RainLab.Translate

### `fib/ren` — Plugin HUB (en desarrollo)
- **Estado actual**: Vacío (solo Plugin.php con métodos vacíos + lang files es/ca/en)
- **Namespace**: `Fib\Ren`
- **Tabla de plugin**: `fib_ren_*`
- **Propósito**: Gestión de contenidos específicos del Balear Circular Hub

---

## Vendor Plugins
| Plugin | Uso |
|--------|-----|
| `rainlab/translate` | Sistema de traducción (locales: es, ca, en) |
| `rainlab/user` | Autenticación y gestión de usuarios |
| `rainlab/builder` | Constructor de interfaces backend |
| `alxy/captcha` | CAPTCHA en formularios |
| `renatio/dynamicpdf` | Generación de PDFs |
| `samuell/contenteditor` | Editor de contenido |
| `vdlp/redirect` | Gestión de redirecciones URL |

---

## Multisite
- **Habilitado**: Sí (3 sites: demo, impulsabalears, fib-hub)
- **Locales**: Español (es, default), Catalán (ca), Inglés (en)
- **Traducción de URLs**: Configurada para Articles, NewInitiatives, ImpulseCompanies, Applications, FocusApps, Publications

---

## Translation Pattern (Patrón de traducción)

### Para modelos con contenido editable:
```php
// En el modelo:
public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];
public $translatable = ['title', 'content', ['slug', 'index' => true]];
```

### Para textos estáticos (key/value):
- Tabla: `*_static_texts` con campos `key` (string, unique) + `content` (text, translatable)
- Componente `StaticTexts` carga todos los registros → `$this->page['texts']`
- Uso en Twig: `{% for text in texts %}{% if text.key == 'mi-clave' %}{{ text.content|raw }}{% endif %}{% endfor %}`

### Para strings en templates:
- Filtro `|_` de RainLab Translate: `{{ 'Texto en español'|_ }}`
- Se gestionan en backend > Translate > Messages

---

## Conventions

### PHP
- **Namespaces**: `Rw\Impulsabalears\Models\*`, `Fib\Ren\Models\*`
- **Modelos**: Eloquent con traits de Validation, TranslatableModel
- **Controllers**: ListController + FormController, configs en YAML
- **Migraciones**: Clases en `updates/`, registradas en `updates/version.yaml`

### Frontend (tema fib-hub)
- **CSS**: BEM obligatorio (`.hub-header__nav-item--active`)
- **Twig**: Usar `|_` para traducciones inline, componente StaticTexts para contenido editable
- **Componentes**: Se registran en `Plugin.php::registerComponents()` y se adjuntan en layouts/pages via YAML front matter

### Backend
- **Navegación**: Se define en `plugin.yaml` bajo `navigation:`
- **Permisos**: Se definen en `plugin.yaml` bajo `permissions:`
- **Lang files**: `lang/{locale}/lang.php` con arrays asociativos

---

## Key File Paths
```
plugins/
├── fib/ren/                    # Plugin HUB (en desarrollo)
│   ├── Plugin.php
│   ├── plugin.yaml
│   └── lang/{es,ca,en}/lang.php
├── rw/impulsabalears/          # Plugin principal FIB
│   ├── Plugin.php              # 97+ components registrados
│   ├── plugin.yaml             # Navegación backend completa
│   ├── models/                 # 151+ modelos Eloquent
│   ├── controllers/            # 85+ controllers CRUD
│   ├── components/             # Componentes frontend
│   └── updates/                # 266 migraciones + version.yaml
├── rw/headers/                 # Headers plugin
├── rw/utils/                   # Utilidades + SEO
└── rainlab/translate/          # Sistema de traducción
themes/
├── impulsabalears/             # Theme FIB (activo, legacy)
└── fib-hub/                    # Theme HUB (en desarrollo)
    ├── layouts/default.htm
    ├── pages/{home,hitos,como-trabajamos,que-hacemos}.htm
    ├── partials/site/{header,footer,cta-banner}.htm
    └── assets/{css,js,img}/    # Generados por FIB-maquetav2
```


