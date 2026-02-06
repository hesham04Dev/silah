```mermaid
erDiagram
    USER ||--o{ SUGGESTION : creates
    USER ||--o{ REPORT : submits
    USER ||--o{ LIKE : "gives"
    USER ||--o{ SATISFACTION_LOG : "records_mood"
    
    DEPARTMENT ||--o{ USER : contains
    
    SUGGESTION ||--o{ LIKE : receives
    SUGGESTION ||--o{ COMMENT : "has"
    
    REPORT ||--o{ REPORT_MESSAGE : "has_chat"
    
    PERK ||--o{ LIKE : "upvoted_by"
    
    USER {
        bigint id PK
        bool is_enabled
        string name
        string email
        string password
        string role "admin or employee"
        unsigned_bigint department_id FK

    }

    DEPARTMENT {
        bigint id PK
        string name
    }

    SUGGESTION {
        bigint id PK
        string title
        text content
        string status "pending/planned/done/rejected"
        unsigned_bigint user_id FK
        datetime created_at
    }

    REPORT {
        bigint id PK
        string category "harassment/safety/tech/..."
        text content
        string status "open/investigating/resolved"
        unsigned_bigint user_id FK "hidden from UI"
        datetime created_at
    }

    SATISFACTION_LOG {
        bigint id PK
        integer score "1 to 10"
        unsigned_bigint user_id FK
        date date_logged
    }

    PERK {
        bigint id PK
        bigint user_id
        string title
        string content
        string category 
        boolean is_enabled
    }

    LIKE {
        bigint id PK
        unsigned_bigint user_id FK
        unsigned_bigint likeable_id "Suggestion or Perk ID"
    }

    REPORT_MESSAGE {
        bigint id PK
        text message
        unsigned_bigint report_id FK
        unsigned_bigint sender_id FK
        datetime created_at
    }
```
```mermaid
erDiagram
    USER ||--o{ SUGGESTION : creates
    USER ||--o{ REPORT : submits
    USER ||--o{ COMMENT : posts
    USER ||--o{ ACTIVITY_LOG : triggers
    USER ||--o{ SATISFACTION_METRIC : records
    
    RULE ||--o{ SUGGESTION : "referenced_in_request"
    
    %% Polymorphic Relationships
    COMMENT }o--|| RULE : "belongs_to"
    COMMENT }o--|| PERK : "belongs_to"
    COMMENT }o--|| SUGGESTION : "belongs_to"
    COMMENT }o--|| REPORT : "belongs_to"

    ACTIVITY_LOG }o--|| RULE : "logs_changes"
    ACTIVITY_LOG }o--|| PERK : "logs_changes"
    ACTIVITY_LOG }o--|| SUGGESTION : "logs_changes"
    ACTIVITY_LOG }o--|| REPORT : "logs_changes"

    RULE {
        bigint id PK
        string title
        text content
        boolean is_enabled
        unsigned_bigint user_id FK
    }

    SUGGESTION {
        bigint id PK
        string type "general, rule_edit, rule_delete"
        unsigned_bigint rule_id FK "NULL if general"
        string title
        text content "Used as the proposed new content for rules"
        string status "pending/planned/done/rejected"
    }

    COMMENT {
        bigint id PK
        text body
        unsigned_bigint user_id FK
        string commentable_type "Rule, Perk, Suggestion, or Report"
        unsigned_bigint commentable_id
    }

    ACTIVITY_LOG {
        bigint id PK
        unsigned_bigint user_id FK
        string action "created, updated, deleted, status_changed"
        string loggable_type
        unsigned_bigint loggable_id
        json changes "old vs new values"
        datetime created_at
    }

    SATISFACTION_METRIC {
        bigint id PK
        unsigned_bigint user_id FK
        integer enps_score "0-10"
        integer mood_score "1-5"
        text feedback
        string period "e.g., Q1_2026 or February_2026"
        datetime created_at
    }
```