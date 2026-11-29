# Documentación: Dashboard Personalizable con Drag & Drop y Pestañas Dinámicas (CodeIgniter 4 Boilerplate v1.6.5)

- **Fecha de generación:** 2026-11-29 10:17:39
- **URL base:** `http://localhost:8080`
- **Modelo IA local:** `qwen2.5:latest`
- **Video Horizontal (16:9):** `TUTORIAL_DASHBOARD_DRAG_DROP_CI4_BOILERPLATE_V165_16x9.mp4`
- **Video Vertical (9:16):** `TUTORIAL_DASHBOARD_DRAG_DROP_CI4_BOILERPLATE_V165_9x16_VERTICAL.mp4`

## Introducción (Guion en cámara)
> Despierta tu productividad con solo un clic. CodeIgniter 4 Boilerplate v1.6.4 y v1.6.5 revolucionan tu experiencia. Personaliza tu dashboard a tu medida con Drag & Drop.

---

## 1. Inicio de sesión en CodeIgniter 4 Boilerplate

Inicia sesión en el panel administrativo de CodeIgniter 4 Boilerplate v1.6.5. Esta acción permite el acceso a funcionalidades personalizadas y pestañas dinámicas guardadas en la base de datos del usuario.

- Verifica que tus credenciales sean correctas y que estés autenticado como el usuario correspondiente.
- Una vez logeado, tu configuración personal y pestañas dinámicas se cargarán automáticamente.

> **Locución (00:00:15):** Accedemos al panel administrativo personalizado, donde cada usuario despliega su configuración única con solo un clic.

![Inicio de sesión en CodeIgniter 4 Boilerplate](capturas/01_inicio_de_sesi_n_en_codeigniter_4_boilerplate.png)

---

## 2. Nuevo Dashboard Personalizable por Usuario

En esta etapa, implementaremos una barra de pestañas dinámicas con opción de estrella para definir la vista inicial, y una sección para funciones comunes listas para recibir módulos arrastrados. 

Viñeta 1:
Asegúrate de configurar correctamente las pestañas dinámicas y sus estrellas en el archivo de configuración.

Viñeta 2:
Utiliza el menú lateral para arrastrar y soltar módulos en la sección de funciones comunes del nuevo dashboard.

> **Locución (00:00:30):** Descubre tu nuevo dashboard personalizable, donde pestañas dinámicas y una barra de estrellas te guían hacia las vistas que más usas.

![Nuevo Dashboard Personalizable por Usuario](capturas/02_nuevo_dashboard_personalizable_por_usuario.png)

---

## 3. Arrastrar y Soltar (Drag & Drop) como Función Común

Implementa el arrastrar y soltar (drag & drop) para transferir módulos al grupo Funciones Comunes. Este proceso detecta URLs reales, ignora menús vacíos y extrae rutas relativas limpias.

---
**VIÑETA 1:** 
Configura las opciones para identificar correctamente URLs y menús vacíos.

---
**VIÑETA 2:** 
Utiliza la función `extractRoute` para extraer y limpiar las rutas relativas de los módulos arrastrados.

> **Locución (00:00:44):** Arrastramos y soltamos módulos con precisión, llenando automáticamente Funciones Comunes.

![Arrastrar y Soltar (Drag & Drop) como Función Común](capturas/03_arrastrar_y_soltar_drag_drop_como_funci_n_com.png)

---

## 4. Acceso Rápido Guardado con Ruta Relativa

Se ajustó la función común para mostrar solo la ruta relativa en la tarjeta de acceso rápido, eliminando IP y dominio fijo. Esto permite que el acceso funcione en cualquier entorno.

   - Verifica que la ruta relativa sea correcta antes de guardar.
   - Prueba la función en ambos entornos (local y producción) para asegurar compatibilidad.

> **Locución (00:00:53):** Configuramos la función común como tarjeta de acceso rápido, mostrando solo la ruta relativa para flexibilidad en entornos locales y de producción.

![Acceso Rápido Guardado con Ruta Relativa](capturas/04_acceso_r_pido_guardado_con_ruta_relativa.png)

---

## 5. Fijar un Módulo como Pestaña Dinámica y Predeterminada

Configuración de un módulo como pestaña dinámica y predeterminada:
- Arrastrar y soltar el módulo en la barra superior de pestañas.
- Seleccionar "Ambos" para que funcione como módulo y pestaña.
- Marcar la casilla "Abrir por defecto" para que se muestre al iniciar el Dashboard.

Viñeta 1:
- "Ambos" permite que el módulo funcione tanto en la barra de pestañas como en el panel principal.

Viñeta 2:
- La casilla "Abrir por defecto" asegura que el módulo esté visible inmediatamente al abrir el Dashboard.

> **Locución (00:01:09):** Soltamos el módulo en la barra y lo configuramos para que sea ambas cosas: un módulo y una pestaña. Lo marcamos como predeterminado para que se muestre al entrar al Dashboard.

![Fijar un Módulo como Pestaña Dinámica y Predeterminada](capturas/05_fijar_un_m_dulo_como_pesta_a_din_mica_y_prede.png)

---

## 6. Pestaña Embebida Limpia con Carga Bajo Demanda

La pestaña embebida se carga con lazy loading, ocultando la barra lateral y el encabezado duplicado de AdminLTE en el iframe. Permite botones de recarga y pantalla completa.

- **Recarga Automática:** Agrega un botón "Recargar" para actualizar el contenido del iframe.
- **Pantalla Completa:** Utiliza un botón "Pantalla Completa" para maximizar el contenido del iframe, ocultando otros elementos.

> **Locución (00:01:25):** Explorando la pestaña embebida con carga bajo demanda, donde la interactividad y el rendimiento son clave.

![Pestaña Embebida Limpia con Carga Bajo Demanda](capturas/06_pesta_a_embebida_limpia_con_carga_bajo_demand.png)

---

## 7. Cambiar la Pestaña por Defecto con un Solo Clic

Permite cambiar la pestaña predeterminada con un solo clic. La petición AJAX actualiza la vista sin recarga.

- Implementa una petición AJAX para actualizar el estado de la pestaña predeterminada.
- Agrega validaciones de token CSRF para seguridad en cada petición AJAX.

> **Locución (00:01:34):** Haz clic en la estrella y cambia la pestaña predeterminada en un instante, sin necesidad de recargar la página.

![Cambiar la Pestaña por Defecto con un Solo Clic](capturas/07_cambiar_la_pesta_a_por_defecto_con_un_solo_cl.png)

---

## 8. Código en GitHub — Commit v1.6.4: Arquitectura Completa (7 archivos)

El commit v1.6.4 de la rama principal implementa la arquitectura completa del dashboard personalizable. Este commit incluye:
- Migración CreateUserDashboardShortcutsTable para la tabla user_dashboard_shortcuts.
- Modelo UserDashboardShortcutModel para interactuar con la base de datos.
- Rutas AJAX en src/Config/Routes.php para manejar las peticiones sin refrescar la página.
- Controlador DashboardController con métodos CRUD seguros y protección CSRF.
- Archivos multilenguaje en src/Language/es y src/Language/en para soporte internacional.
- Vista interactiva src/Views/dashboard.php con funcionalidad de drag & drop y pestañas dinámicas.

> **Locución (00:01:46):** Exploramos el commit v1.6.4 que introduce la arquitectura completa del dashboard personalizable, con drag & drop y pestañas dinámicas.

![Código en GitHub — Commit v1.6.4: Arquitectura Completa (7 archivos)](capturas/08_c_digo_en_github_commit_v1_6_4_arquitectura_c.png)

---

## 9. Código en GitHub — Commit v1.6.5: Rutas Relativas Dinámicas

En este commit, se implementaron funciones para normalizar y resolver URLs dinámicas, mejorando la funcionalidad del dashboard. Ahora, tanto el acceso directo como las pestañas funcionan sin problemas, independientemente del método de acceso (IP local o dominio).

Viñeta 1:
`extractRelativePath()` extrae la ruta relativa del URL, asegurando que el frontend funcione correctamente en diferentes entornos.

Viñeta 2:
`normalizeRelativeUrl()` y `buildDynamicUrl()` resuelven y construyen URLs dinámicas en el backend, garantizando que el sistema funcione sin errores en cualquier acceso.

> **Locución (00:02:00):** Hemos logrado una integración perfecta entre frontend y backend en nuestro dashboard, permitiendo rutas relativas dinámicas y pestañas interactivas.

![Código en GitHub — Commit v1.6.5: Rutas Relativas Dinámicas](capturas/09_c_digo_en_github_commit_v1_6_5_rutas_relativa.png)

---

## Cierre
> Invito a todos a echar un vistazo al nuevo Dashboard personalizable de CodeIgniter 4 Boilerplate en GitHub y a suscribirse al canal Cesar Systems. ¡Tu apoyo en Patreon es muy valorado!
