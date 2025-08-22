# Notas sobre la Arquitectura y Patrones de Diseño

## 1. Arquitectura General

Este proyecto sigue una **arquitectura modular y en capas**, inspirada en **Arquitectura Hexagonal (Ports & Adapters)** y principios de **Clean Architecture**:

- **Capa de Controladores (`App\Http\Controllers`)**  
  Punto de entrada para las peticiones HTTP.  
  Cada sistema externo envía respuestas de encuestas a su endpoint en:  
  `/api/external/survey-responses/system-{a..f}`  
  Los controladores delegan la transformación de los datos a **adapters** y pasan la información normalizada al servicio.

- **Capa de Adapters (`App\Adapters\Survey`)**  
  Cada sistema externo (SystemA, SystemB, … SystemF) tiene su propio adapter que implementa la interfaz común:  
  `SurveyAdapterInterface`.  
  Responsabilidades:  
  - Convertir payloads heterogéneos (JSON, XML, CSV, timestamps en distintos formatos) en un DTO normalizado (`SurveyAnswerDTO`).  
  - Validar campos requeridos. Si son inválidos, lanzar `InvalidSurveyAnswerException`.

- **Capa de Servicios (`App\Services\Surveys`)**  
  `SurveyAnswerService` es el servicio de aplicación encargado de orquestar la persistencia de respuestas de encuestas.  
  Método principal: `perform()` → recibe los datos normalizados y llama internamente a `realPerform()`.  
  En los tests, este servicio se **mockea** para no depender de la base de datos.

- **Capa de Dominio / Repositorios (`App\Repositories`)**  
  Abstrae las operaciones de persistencia para:  
  - `User`  
  - `Survey`  
  - `Question`  
  - `Answer`  

- **Infraestructura**  
  Implementaciones concretas de los repositorios usando Eloquent.  
  En los tests no son necesarias porque el servicio está mockeado.

---

## 2. Patrones de Diseño Aplicados

### **Adapter Pattern**
Cada sistema tiene un formato distinto:  
- JSON con claves diferentes (System A, B, C, F)  
- XML (System D)  
- CSV (System E)  

Para aislar esa complejidad, creamos un adapter por sistema (`SystemAAdapter`, `SystemBAdapter`, …) que implementa `SurveyAdapterInterface`.  
De esta forma, el controlador simplemente selecciona el adapter correcto y recibe un DTO uniforme.

---

### **DTO (Data Transfer Object)**
`SurveyAnswerDTO` es la representación común de una respuesta de encuesta:  

```php
class SurveyAnswerDTO {
    public function __construct(
        public string $email,
        public string $surveyId,
        public string $questionId,
        public string $answer,
        public string $answeredAt
    ) {}
}
```

Esto garantiza que el servicio siempre reciba datos consistentes, sin importar el origen.

---

### **Inversión de Dependencias**
- Los controladores dependen de la interfaz `SurveyAdapterInterface`.  
- El servicio depende de interfaces de repositorio (`UserRepositoryInterface`, etc.).  
- En los tests, se mockea `SurveyAnswerServiceInterface`.  
- Así se consigue un sistema extensible y fácil de probar.

---

### **Manejo de Excepciones**
- Si el payload es inválido o incompleto, el adapter lanza `InvalidSurveyAnswerException`.  
- El controlador la captura y responde con **422 Unprocessable Entity**.  
- Esto asegura respuestas consistentes a los clientes.

---

### **Estrategia (Strategy Pattern)**
La selección del adapter actúa como un **Strategy**:  
cada sistema tiene una estrategia distinta para transformar datos, pero todos comparten la misma interfaz.

---

## 3. Cambios Adicionales

- En el `composer.json` añadimos dependencias para poder procesar XML:  
  ```json
  "ext-simplexml": "*",
  "ext-libxml": "*"
  ```

  - Se añadió un **Makefile** para facilitar la operación del proyecto:
    ```makefile
    up:
      docker compose up -d --build

    
    destroy:
      docker compose down -v
    
    test:
      docker exec -it answer_hub-app php artisan test
    
    hidrate:
      docker compose run --rm app php artisan migrate:fresh
    
    fix:
      docker exec -it answer_hub-app php vendor/bin/php-cs-fixer fix
    
    clear:
      docker exec -it answer_hub-app php artisan config:clear
      docker exec -it answer_hub-app php artisan cache:clear
      docker exec -it answer_hub-app php artisan route:clear
      docker exec -it answer_hub-app php artisan view:clear 
    ```

---

## 4. Beneficios

- **Extensible**: agregar un nuevo sistema externo (SystemG) solo requiere un nuevo adapter.  
- **Testable**: el servicio se mockea, por lo que las pruebas no dependen de la base de datos.  
- **Separación de responsabilidades**:  
  - Controladores → enrutan  
  - Adapters → transforman y validan  
  - Servicios → aplican reglas de negocio  
  - Repositorios → persistencia  
- **Consistencia**: el servicio siempre recibe un DTO uniforme.  

---

## 5. Diagrama de Flujo

```text
        ┌───────────────┐
        │   Request      │
        │ (System A-F)   │
        └───────┬───────┘
                │
                ▼
        ┌──────────────────┐
        │   Controller      │
        └───────┬──────────┘
                │ selecciona adapter
                ▼
        ┌──────────────────┐
        │   Adapter (A-F)   │
        │  transforma +     │
        │  valida payload   │
        └───────┬──────────┘
                │ produce DTO
                ▼
        ┌──────────────────┐
        │  SurveyAnswerDTO  │
        └───────┬──────────┘
                │
                ▼
        ┌──────────────────┐
        │ SurveyAnswerSvc   │
        └───────┬──────────┘
                │ usa repos
                ▼
        ┌──────────────────┐
        │  Repositorios     │
        └──────────────────┘
```

---

## 6. Resumen

El proyecto implementa:
- Arquitectura limpia inspirada en Hexagonal.  
- Patrones: **Adapter**, **DTO**, **Inversión de Dependencias**, **Estrategia**.  
- Mecanismos de validación y manejo de errores robustos.  
- Tests con samples reales para asegurar la integración.  
- Automatización con `Makefile`.  
- Dependencias extra (`ext-simplexml`, `ext-libxml`) para soporte XML.
