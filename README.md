# Almaé – Joyería con intención (tema de WordPress)

Tema de bloques de WordPress hecho a medida para Almaé, una línea de pulseras hechas a mano y cajas de regalo de Zhantall.

**Sitio en vivo:** [almae.zhantall.com](https://almae.zhantall.com)

## Qué incluye

- **Portada armada con patrones propios:** portada con foto, valores de la marca, colecciones de pulseras, "el ritual" en tres pasos, cajas de regalo y una afirmación del día.
- **Tienda con WooCommerce:** menú con tienda, carrito y cuenta del cliente.
- **Identidad visual en `theme.json`:** paleta de ocho colores (marfil, dorado, lavanda, salvia y otros), tipografías Cormorant Garamond y Jost alojadas en el propio tema, y estilos de botones y enlaces.
- **Diseño responsive** con ajustes de contraste para leer bien en el celular.

## Tecnologías

- WordPress 6.7 o superior, tema de bloques (Full Site Editing)
- Tema hijo de Twenty Twenty-Five
- WooCommerce
- PHP, HTML de bloques, CSS y `theme.json`
- Alojado en Hostinger

## Estructura

```
├── style.css            Datos del tema y detalles de estilo
├── theme.json           Colores, tipografías y estilos globales
├── functions.php        Carga de estilos y categoría de patrones
├── templates/
│   └── front-page.html  Portada
├── parts/
│   ├── header.html      Encabezado con menú y cuenta
│   └── footer.html      Pie con enlaces
└── patterns/            Secciones de la portada (hero, valores, colecciones, ritual, cajas, afirmación)
```

Las fotos de producto (`assets/images/`) y las fuentes (`assets/fonts/`) no están en este repositorio. Se pueden ver en el sitio en vivo.

## Instalación

1. Instalá el tema Twenty Twenty-Five y WooCommerce.
2. Copiá esta carpeta en `wp-content/themes/almae/` y agregá las carpetas `assets/images/` y `assets/fonts/`.
3. Activá el tema desde **Apariencia → Temas**.

## Autoría

Diseño y desarrollo: **Nathaly Cisneros**, desarrollo de sitios web para emprendedores y profesionales.

Los textos, el nombre y las fotos pertenecen a Almaé y Zhantall.
