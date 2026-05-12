# 🛡️ Web Compliance & Data Extraction Demo

Este proyecto es una demostración técnica de una landing page profesional que integra **cumplimiento normativo estricto (RGPD/LOPDGDD)** y un sistema de **extracción de datos** mediante expresiones regulares.

## 📋 Características Principales

### 1. Cumplimiento Legal (Privacy by Design)
El proyecto implementa las directivas de la Agencia Española de Protección de Datos (AEPD):
*   **Consentimiento Explícito:** El formulario de contacto bloquea el envío hasta que el usuario marca activamente la casilla de política de privacidad.
*   **Información por Capas:** Incluye una "Capa 1" informativa con los detalles básicos del responsable, finalidad y derechos (ARSULI) al pie del formulario.
*   **Gestión de Cookies:** Banner informativo con persistencia en `localStorage` para cumplir con la LSSI-CE.

### 2. Extracción de Datos (Regex Engine)
Incluye un módulo de procesamiento de documentos (PDF/Texto) capaz de:
*   Identificar códigos de módulos profesionales (4 dígitos).
*   Validar la integridad de los títulos asociados.
*   Generar scripts SQL automáticos para la inserción en bases de datos.

## 🛠️ Tecnologías Utilizadas
*   **Frontend:** HTML5, CSS3 (Variables dinámicas), JavaScript ES6.
*   **Backend:** PHP (Validación de seguridad y procesamiento de formularios).
*   **Seguridad:** Sistema *Honeypot* para la prevención de spam sin afectar la UX.

## 📂 Estructura de Archivos
* `index.php` / `index.html`: Punto de entrada principal con la interfaz de usuario.
* `styles.css`: Estilos visuales del proyecto.
* `README.md`: Documentación técnica (este archivo).

## ⚖️ Aviso Legal
Este proyecto es una demo técnica. Los textos legales incluidos deben ser adaptados por un profesional jurídico antes de su uso en entornos de producción reales.