# DER - Role Carioca Viagens ERP

```mermaid
erDiagram
    users ||--o{ audit_logs : gera
    users ||--o{ access_logs : acessa
    users ||--o{ erp_records : cria
    erp_modules ||--o{ erp_records : organiza
    customers ||--o{ support_tickets : abre
    customers ||--o{ quote_requests : solicita
    customers ||--o{ reservations : possui
    reservations ||--o{ payment_transactions : recebe
    support_tickets ||--o{ chat_messages : possui
    calendar_sources ||--o{ calendar_events : contem
    notification_templates ||--o{ notification_logs : gera
    notification_templates ||--o{ email_queue : agenda
    waf_rules ||--o{ waf_events : dispara
    users ||--o{ system_notifications : recebe

    users {
        bigint id PK
        string name
        string email UK
        string phone
        string document
        string password
        string preferred_theme
        boolean force_password_change
    }

    erp_modules {
        bigint id PK
        string slug UK
        string name
        string group
        json fields
    }

    erp_records {
        bigint id PK
        bigint erp_module_id FK
        string module_slug
        string title
        decimal amount
        json data
    }

    customers {
        bigint id PK
        string name
        string document
        string email
        string whatsapp
        string passport
        string password
    }

    quote_requests {
        bigint id PK
        bigint customer_id FK
        string protocol UK
        string destination
        decimal budget
        string status
    }

    reservations {
        bigint id PK
        bigint customer_id FK
        string code UK
        string title
        decimal gross_amount
        decimal paid_amount
        string status
    }

    payment_transactions {
        bigint id PK
        bigint reservation_id FK
        bigint customer_id FK
        string gateway
        string method
        string status
        decimal amount
        string gateway_payment_id
    }

    finance_transactions {
        bigint id PK
        string type
        decimal amount
        date due_date
        string payment_method
        string status
    }
```

As tabelas de permissao seguem o pacote Spatie Permission: `roles`, `permissions`, `model_has_roles`, `model_has_permissions` e `role_has_permissions`.
