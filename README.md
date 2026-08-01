# AulaLetras 9 — Paquete Spec PolkDev v2.0

Este directorio contiene la especificación contractual del sistema web educativo de Lengua y Literatura para noveno curso de la Unidad Educativa “22 de Marzo”. La implementación debe mantener trazabilidad entre requisito, caso de uso, historia, backlog, código y prueba.

## Estado del flujo

```text
[PolkDev | Fase: f2 | Skill: K-001 Spec Builder]
Estado: COMPLETADO — pendiente de aprobación para f3
Plazo contractual: 3 días intensivos
Alcance: MVP académico completo y demostrable
```

## Artefactos

| Archivo | Contenido |
|---|---|
| `S01-objetivos.md` | Propósito, objetivos SMART y criterios de éxito |
| `S02-alcance.md` | Límites IN/OUT, actores, supuestos y restricciones |
| `S03-arquitectura.md` | Arquitectura propuesta, componentes, datos y despliegue |
| `S04-casos-de-uso.md` | Flujos actor-sistema y condiciones |
| `S05-requisitos.md` | RF, RNF y reglas de negocio |
| `S06-backlog.md` | Ítems priorizados, dependencias y estimaciones |
| `S07-historias-usuario.md` | Historias y criterios Gherkin |
| `S08-cronograma.md` | Plan ejecutable de tres días |
| `S09-decisiones-tecnicas.md` | ADR y consecuencias técnicas |
| `S10-glosario.md` | Lenguaje del dominio |
| `S11-riesgos.md` | Riesgos, impacto y mitigación |
| `S12-metricas-calidad.md` | Umbrales y evidencias de validación |
| `TRAZABILIDAD.md` | Mapeo RF → UC → HU → backlog → prueba |

## Reglas operativas

1. No implementar funcionalidad sin RF y HU asociados.
2. Añadir `Ref: RF-XX, HU-XX` en módulos, servicios o pruebas relevantes.
3. Registrar cambios de arquitectura en S09 antes de modificar la solución.
4. No ampliar S02 durante los tres días sin sustituir otro ítem de esfuerzo equivalente.
5. No almacenar secretos, claves ni contraseñas reales en Git.
6. Una funcionalidad solo está terminada cuando cumple su criterio, autorización y prueba.

## Stack aprobado

Laravel 12, PHP 8.2+, MySQL/MariaDB, Blade, Bootstrap 5, sesiones web, middleware de rol, Policies, Storage privado, PDF y XLSX.

