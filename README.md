# PetsLove

Aplicación web para la gestión integral del cuidado de mascotas.

PetsLove es un proyecto desarrollado por Alberto García Quintana con el objetivo de centralizar en una sola plataforma toda la información relevante sobre el cuidado de las mascotas. La aplicación permite al usuario registrar y consultar datos básicos, controles de salud, vacunas, citas veterinarias, dietas personalizadas, archivos multimedia y guías de cuidados, aportando una visión más ordenada, práctica y accesible del bienestar de cada animal.

## Autor

- Alberto García Quintana

## Descripción del proyecto

PetsLove nace como una solución web orientada a dueños de mascotas que necesitan organizar de forma sencilla toda la información importante de sus animales. En muchos casos, los datos relacionados con la salud, la alimentación o las visitas al veterinario quedan repartidos entre papeles, agendas, fotografías, mensajes o recuerdos personales. Esto dificulta el seguimiento diario y aumenta la posibilidad de olvidos.

La aplicación reúne esa información en un único entorno privado para cada usuario. De esta manera, cada propietario puede gestionar una o varias mascotas desde un mismo panel, manteniendo un historial accesible y estructurado de todo lo relacionado con su cuidado.

## Problema o necesidad que pretende resolver

PetsLove pretende resolver la falta de organización en la gestión diaria del cuidado de las mascotas. Cuando la información se encuentra dispersa, resulta más difícil recordar vacunas pendientes, revisar citas próximas, consultar datos médicos anteriores o mantener un control adecuado de la alimentación y el estado general del animal.

Frente a esa situación, la aplicación ofrece una herramienta centralizada que ayuda a:

- Evitar olvidos en vacunas, revisiones y citas veterinarias.
- Mantener un historial de salud actualizado para cada mascota.
- Consultar rápidamente información relevante desde un solo lugar.
- Mejorar la organización del propietario en el cuidado diario.
- Favorecer un seguimiento más responsable del bienestar animal.

## Objetivos

- Centralizar en un solo lugar la información relevante del cuidado de cada mascota.
- Facilitar el seguimiento de salud, vacunas, citas y alimentación.
- Mejorar la organización del propietario en el cuidado diario de sus animales.
- Ofrecer una aplicación web sencilla, intuitiva y accesible para consultar y registrar información.
- Favorecer un seguimiento más responsable del bienestar animal.

## Funcionalidades principales

- Registro e inicio de sesión de usuarios.
- Gestión de varias mascotas por usuario.
- Registro de datos básicos de cada mascota.
- Seguimiento de salud con controles, síntomas, tratamientos y observaciones.
- Control de vacunas y próximos refuerzos.
- Gestión de citas veterinarias.
- Planificación de dietas o rutinas de alimentación.
- Almacenamiento de archivos multimedia asociados a cada mascota.
- Consulta de guías de cuidados por especie y raza.
- Panel principal con resumen general de la actividad del usuario.

## Módulos de la aplicación

| Módulo | Descripción |
| --- | --- |
| Autenticación | Permite registrar usuarios, iniciar sesión y mantener un espacio privado por cuenta. |
| Dashboard | Muestra un resumen del estado general del usuario: mascotas, controles, vacunas, citas, dietas y archivos. |
| Mascotas | Gestiona la ficha básica de cada animal: nombre, especie, raza, sexo, fecha de nacimiento, peso y notas. |
| Salud | Permite registrar revisiones, peso, estado general, síntomas, tratamientos y observaciones. |
| Vacunas | Guarda el historial de vacunas, veterinario responsable y fechas de próximos refuerzos. |
| Citas | Organiza visitas veterinarias con fecha, motivo, clínica y observaciones. |
| Dietas | Registra planes alimenticios adaptados a cada mascota. |
| Multimedia | Permite subir fotos, vídeos o documentos y asociarlos a una mascota. |
| Guía | Ofrece recomendaciones de cuidados, comportamiento, enfermedades y dieta según especie y raza. |

## Valor aportado por la aplicación

PetsLove no solo almacena datos, sino que actúa como una agenda digital de seguimiento para mascotas. Su valor principal está en mejorar la organización del usuario y facilitar un cuidado más constante, ordenado y responsable. La aplicación aporta comodidad, control y rapidez de consulta, especialmente útil cuando se tienen varias mascotas o cuando se necesita acceder de forma ágil a información sanitaria y de seguimiento.

## Tecnologías utilizadas

- PHP 8
- MySQL / MariaDB
- HTML5
- JavaScript
- Bootstrap 5
- XAMPP como entorno local de desarrollo

## Capturas de pantalla

### Pantalla de inicio de sesión

![Pantalla de inicio de sesión de PetsLove](docs/screenshots/login.png)

### Panel principal

![Panel principal de PetsLove](docs/screenshots/dashboard.png)

### Gestión de mascotas

![Pantalla de gestión de mascotas en PetsLove](docs/screenshots/mascotas.png)

## Estructura general del proyecto

```text
TFG2/
├── api_auth.php
├── api_citas.php
├── api_dashboard.php
├── api_dietas.php
├── api_guia.php
├── api_helper.php
├── api_mascotas.php
├── api_multimedia.php
├── api_salud.php
├── api_vacunas.php
├── auth.php
├── index.html
├── register.html
├── dashboard.html
├── mascotas.html
├── salud.html
├── vacunas.html
├── citas.html
├── dietas.html
├── multimedia.html
├── guia.html
├── bootstrap/
├── db_petslove/
└── uploads/
```

## Requisitos para ejecutarlo en local

- XAMPP con Apache y MySQL activos.
- PHP 8.0 o superior.
- MySQL o MariaDB.
- Navegador web actualizado.
- Permisos de escritura en la carpeta `uploads/` para gestionar archivos multimedia.

## Instrucciones básicas para utilizar o visualizar el proyecto

1. Clona o descarga este repositorio.
2. Coloca la carpeta del proyecto dentro de `htdocs` de XAMPP.
3. Inicia los módulos Apache y MySQL desde el panel de XAMPP.
4. Crea una base de datos llamada `petslove`.
5. Configura, si es necesario, las credenciales de conexión en `db_petslove/Database.php`.
6. Asegúrate de disponer de la estructura de base de datos utilizada por el proyecto.
7. Accede desde el navegador a `http://localhost/TFG2/`.
8. Crea una cuenta de usuario o inicia sesión si ya dispones de una.
9. Registra tus mascotas y utiliza los módulos de salud, vacunas, citas, dietas, multimedia y guía para gestionar su seguimiento.

## Estructura de base de datos esperada

La aplicación trabaja con las siguientes tablas principales:

- `usuarios`
- `mascotas`
- `salud_mascotas`
- `vacunas`
- `citas_veterinarias`
- `dietas`
- `multimedia`
- `guia_cuidados`

## Flujo básico de uso

1. El usuario crea una cuenta o inicia sesión.
2. Registra una o varias mascotas.
3. Añade información sanitaria, vacunas, citas y dietas según sea necesario.
4. Guarda archivos relacionados con cada mascota.
5. Consulta el panel principal para ver el resumen general.
6. Accede a la guía de cuidados para obtener información orientativa.

## Posibles mejoras futuras

- Edición y eliminación avanzada de registros desde todos los módulos.
- Recordatorios automáticos para vacunas y citas.
- Panel de administración o estadísticas ampliadas.
- Exportación de historiales en PDF.
- Mejora visual y versión responsive más avanzada.
- Filtros y búsquedas más completas.

## Estado del proyecto

Proyecto académico funcional orientado a demostrar una solución web completa para la gestión de mascotas.

## Repositorio

Repositorio en GitHub:

- https://github.com/albertogarciaquintana5-jpg/TFG2
