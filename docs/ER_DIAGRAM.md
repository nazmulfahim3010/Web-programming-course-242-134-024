# Database design (ER diagram)

```mermaid
erDiagram
    USERS ||--o{ PLOTS : owns
    USERS ||--o{ CROPS : owns
    USERS ||--o{ EXPENSES : owns
    USERS ||--o{ HARVESTS : owns
    USERS ||--o{ API_TOKENS : issues
    PLOTS ||--o{ CROPS : contains
    PLOTS ||--o{ EXPENSES : "costs on"
    PLOTS ||--o{ HARVESTS : "sales from"
    CROPS ||--o{ HARVESTS : yields
    CROPS |o--o{ EXPENSES : "costs of"

    USERS { bigint id PK string name string email UK string password }
    PLOTS { bigint id PK bigint user_id FK string name decimal area string area_unit string location string soil_type text notes }
    CROPS { bigint id PK bigint user_id FK bigint plot_id FK string name string variety string season date planted_on date expected_harvest_on string status }
    EXPENSES { bigint id PK bigint user_id FK bigint plot_id FK bigint crop_id FK_nullable string category decimal amount date spent_on string description }
    HARVESTS { bigint id PK bigint user_id FK bigint plot_id FK bigint crop_id FK decimal quantity string unit decimal price_per_unit string buyer_name date harvested_on }
    API_TOKENS { bigint id PK bigint user_id FK string name string token_hash UK timestamp last_used_at }
```

Notes
- Every record carries `user_id`, so each query is scoped to the logged-in farmer (and to the token owner in MCP).
- `plots(user_id, name)` is unique. Deleting a plot or user cascades; deleting a crop keeps its expenses (`crop_id` becomes null).
- Income is `quantity x price_per_unit`; profit is income minus expenses (see `ProfitService`).
- Only the SHA-256 hash of an API token is stored.
