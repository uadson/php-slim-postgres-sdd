# Feature Spec: <Feature Name>

## 1. Context & Goal
Describe the problem, scope, and business goal in 2-4 sentences.

## 2. Domain Model & Database Changes
- Tables / columns / indexes / constraints to add or modify via Phinx migration.
- Migration class name: `<YYYYMMDDHHMMSS>_<SnakeCaseName>.php`

## 3. HTTP / API Contract
### `<METHOD> <PATH>`
- **Request Headers / Query / Body**:
```json
{}
```
- **Success Response (`<STATUS>`)**:
```json
{}
```
- **Error Responses**:
  - `400` / `422` validation error
  - `404` resource not found

## 4. Architecture & Implementation Plan
- Action(s): `src/Action/...`
- Service(s): `src/Service/...`
- Repository(ies): `src/Repository/...`
- Route registration: `config/routes.php`
- DI bindings (if needed): `config/container.php`

## 5. Acceptance Criteria & Verification
- [ ] Phinx migration applies cleanly (`make migrate`) and rolls back cleanly (`make migrate-rollback`).
- [ ] Unit/integration tests added under `tests/` and passing (`make test`).
- [ ] Static analysis passes with 0 errors (`make analyse`).
