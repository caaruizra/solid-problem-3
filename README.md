# Hospital Appointments -- PHP Project (SOLID Analysis)

Proyecto académico en PHP que modela un flujo básico de gestión de citas
médicas para una entidad hospitalaria.

El objetivo principal del proyecto es servir como base para el análisis
de principios SOLID por parte de los estudiantes.\
El sistema funciona correctamente desde el punto de vista funcional,
pero contiene decisiones de diseño que permiten evaluar problemas
estructurales.

------------------------------------------------------------------------

## 📌 Objetivo Académico

Este proyecto fue diseñado para:

-   Modelar un flujo típico de citas médicas:
    -   Listado de médicos
    -   Listado de pacientes
    -   Agendamiento de cita
    -   Cancelación de cita
    -   Consulta de citas
-   Permitir análisis estructural del diseño orientado a objetos
-   Identificar violaciones de principios SOLID
-   Discutir refactorización y mejoras arquitectónicas

------------------------------------------------------------------------

## 🏗️ Estructura del Proyecto

    hospital-appointments/
      config/
        config.php
      public/
        index.php
      src/
        autoload.php
        Controllers/
        Entities/
        Infrastructure/
        Repositories/
        Services/
      storage/
        appointments.json

------------------------------------------------------------------------

## ▶️ Cómo Ejecutar

Desde la raíz del proyecto:

``` bash
php -S localhost:8000 -t public
```

Abrir en navegador:

    http://localhost:8000

------------------------------------------------------------------------

## 🔄 Flujo Funcional

1.  Seleccionar paciente
2.  Seleccionar médico
3.  Ingresar fecha y hora
4.  Agendar cita
5.  Cancelar cita por ID
6.  Visualizar listado de citas

Es posible alternar entre dos implementaciones de repositorio:

    http://localhost:8000/?repo=file
    http://localhost:8000/?repo=legacy

------------------------------------------------------------------------

## 🧠 Principios SOLID para Análisis

### 1️⃣ Liskov Substitution Principle (LSP)

### 2️⃣ Single Responsibility Principle (SRP)

### 3️⃣ Dependency Inversion Principle (DIP)

------------------------------------------------------------------------

## 📌 Requisitos

-   PHP 8+
-   Servidor embebido de PHP

------------------------------------------------------------------------

Proyecto diseñado con fines académicos para análisis estructural.
