# Documentación de Sistema de Monitorización Básica

Este proyecto implementa una solución de observabilidad mínima y funcional utilizando el stack de Prometheus. La infraestructura se basa en la recolección de métricas de hardware mediante un exportador especializado y el almacenamiento de dichas métricas en una base de datos de series temporales.

## 1. Descripción de la Configuración

La arquitectura se divide en dos componentes principales gestionados mediante Docker. El primero es **Node Exporter**, que actúa como un agente de monitorización de bajo nivel; este servicio tiene acceso al sistema de archivos del host para extraer datos de rendimiento. El segundo es **Prometheus**, que se configura como el servidor central encargado de realizar el "scraping" (recolección) de los datos expuestos por el exportador en intervalos definidos.

Para que la comunicación sea efectiva, el archivo `prometheus.yml` define un `job` específico que apunta al nombre del servicio del exportador dentro de la red interna de Docker, garantizando que el flujo de datos sea constante y automático.

## 2. Consultas de Métricas (Queries)

Una vez que el sistema está operativo, la extracción de información se realiza mediante el lenguaje PromQL. Para este hito, se han definido tres métricas esenciales que permiten diagnosticar la salud del nodo:

*   **Carga de CPU (`node_load1`):** Representa el número medio de procesos que están en ejecución o esperando ser ejecutados durante el último minuto. Es el indicador principal para detectar saturación en el procesador.
*   **Memoria RAM Disponible (`node_memory_MemAvailable_bytes`):** Esta métrica indica la cantidad de memoria física que puede ser utilizada inmediatamente sin entrar en procesos de intercambio (swapping), proporcionando una visión real de la capacidad libre.
*   **Espacio en Disco (`node_filesystem_avail_bytes`):** Muestra el almacenamiento restante en el sistema de archivos. Generalmente se filtra por el punto de montaje raíz para observar el disco principal.

## 3. Visualización y Análisis de Gráficos

La interfaz gráfica de Prometheus (accesible por defecto en el puerto `9090`) permite transformar los datos tabulares en representaciones visuales. Para visualizar los gráficos, el usuario debe navegar a la pestaña **"Graph"** tras ejecutar una consulta. 

Es fundamental ajustar el selector de tiempo (ej. 1h, 15m, 1m) para observar la granularidad de los datos. Si la gráfica no muestra líneas de datos tras el despliegue, se recomienda activar la opción **"Use local time"** en los controles del panel, lo que sincroniza el eje temporal del navegador con la marca de tiempo de los datos almacenados en el contenedor.

## 4. Verificación del Estado del Sistema

La robustez de la monitorización depende de que la conexión entre Prometheus y sus objetivos esté activa. Para verificar esto, la documentación técnica establece el uso del panel de **"Targets"** (ubicado en el menú superior bajo la sección *Status*).

Un estado **"UP"** en color verde confirma que Prometheus está alcanzando el endpoint del Node Exporter correctamente. Si el estado es **"DOWN"**, se debe revisar la resolución de nombres en la red de Docker o asegurar que el puerto `9100` del exportador esté correctamente expuesto y funcionando.
