# Reporte de Cambios y Mejoras - Proyecto STUDIO FILM

Este documento detalla todos los cambios y nuevas implementaciones realizadas en el proyecto web "STUDIO FILM".

## 1. Creación de Páginas de Servicios (Integración de Estilos de Redes Sociales)
Se crearon dos nuevas páginas para mostrar los trabajos del estudio, emulando la interfaz de plataformas populares para una experiencia de usuario más familiar e interactiva.

### Página de Bodas (`bodas.html`)
- **Estilo**: Inspirado en el modo oscuro de **YouTube**.
- **Archivo CSS**: `youtube-style.css`.
- **Detalles**:
  - Implementación de un banner con una imagen de portada mejorada (desenfocada originalmente, corregida con un filtro de enfoque mediante un script de Python -> `fotoportada_sharp.png`).
  - Se eliminaron elementos innecesarios (botón de suscripción, menús secundarios) para darle un diseño más minimalista.
  - Diseño de cuadrícula (Grid) para la visualización de los videos de bodas.

### Página de Eventos Sociales (`eventos.html`)
- **Estilo**: Inspirado en una Fan Page de **Facebook** (Dark Mode).
- **Archivo CSS**: `facebook-style.css`.
- **Detalles**:
  - Implementación de banner panorámico (usando la imagen `fotoportada_sharp.png`) con foto de perfil circular.
  - Se eliminaron botones innecesarios de interacción (WhatsApp, Siguiendo, Mensaje) y pestañas (Menciones, Reels, En vivo) a petición para limpiar la interfaz.
  - Se configuró la caja de "Detalles" en la columna izquierda eliminando el correo electrónico y la web, dejando únicamente la etiqueta "Producción Audiovisual" y el número de contacto.
  - Sección derecha imitando el "Muro" (Timeline) con publicaciones estilo Facebook (cabecera, fotos en mosaico, botones de me gusta/comentar).

## 2. Modificaciones en la Página Principal (`index.html`)
- Se actualizaron las tarjetas de servicios para que funcionen como botones o enlaces directos hacia sus respectivas páginas (`bodas.html` y `eventos.html`).
- Limpieza general de elementos solicitados en el inicio (se borraron las secciones de "Fotografía profesional", "Edición y post-producción", y "Videos corporativos").

## 3. Implementación del Modo Claro / Oscuro (Toggle Theme)
Se implementó la funcionalidad de cambiar entre tema claro y oscuro de manera global.
- **Botón Vistoso**: Se agregó un botón interactivo y moderno (círculo flotante con gradiente y sombras) en la cabecera (junto a los iconos sociales) de `index.html`, `bodas.html` y `eventos.html`.
  - En **Modo Oscuro**: Fondo degradado en color rojo (el primario de la marca) para hacer resaltar un ícono de Sol blanco.
  - En **Modo Claro**: Fondo degradado oscuro para que el ícono de la Luna destaque.
- **Lógica JavaScript (`script.js`)**: 
  - Script añadido para cambiar las variables globales CSS (`light-mode`).
  - Uso de `localStorage` para recordar la preferencia del usuario de modo que si navega hacia "Bodas" o "Eventos" la página respete si el usuario eligió dejarlo claro u oscuro.
- **Adaptación Automática de Colores**:
  - **Corrección de Encabezado (`styles.css`)**: Se forzó a que el encabezado principal se vuelva blanco translúcido en el modo claro. Así, el logotipo ("STUDIO FILM") contrastará en gris oscuro/negro y se lee de maravilla.
  - **Textos e Íconos**: Las listas de detalles de la página de Facebook y los iconos de redes sociales cambian dinámicamente a tonalidades oscuras para no volverse "invisibles" sobre los fondos ahora blancos.

## 4. Limpieza de Archivos
- Durante el proceso se generaron temporalmente algunos scripts en Python (`append_theme.py`, etc.) para inyectar configuraciones pesadas de CSS. Éstos se borraron al finalizar para entregar un repositorio limpio y ordenado, compuesto enteramente por archivos web estándar (`.html`, `.css`, `.js`).
