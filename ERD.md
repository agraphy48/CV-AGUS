# ERD Visual — CV Agus Setiawan

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at
        string password
        string role
    }

    PROFILES {
        bigint id PK
        string name
        string degree
        string title
        string nidn
        string nip
        text bio
        text avatar_url
        text hero_image_url
        integer citations
        integer h_index
        integer i10_index
        decimal sinta_score_3yr
        decimal sinta_score_overall
        string google_scholar
        string sinta
        string scopus
        string orcid
        string research_gate
    }

    COURSES {
        bigint id PK
        string code
        string title
        integer semester
        integer sks
        enum category
        json syllabus
    }

    PUBLICATIONS {
        bigint id PK
        string title
        json authors
        integer year
        enum type
        string indexation
        integer citation_count
        text abstract
    }

    BOOK_HKIS {
        bigint id PK
        enum type
        string title
        integer year
        string registration_number
    }

    PKM_PROJECTS {
        bigint id PK
        string title
        integer year
        string location
        string partner
        json outcomes
    }

    CERTIFICATIONS {
        bigint id PK
        string title
        string issuer
        integer year
        enum type
    }

    AWARDS {
        bigint id PK
        string title
        string event
        string issuer
        integer year
        string category
    }

    ORGANIZATIONS {
        bigint id PK
        string role
        string organization_name
        string period
        enum level
    }

    WORK_EXPERIENCES {
        bigint id PK
        string position
        string company
        boolean is_current
        string type
        json achievements
    }

    PROJECTS {
        bigint id PK
        string title
        string client
        string status
        json tech_stack
        integer sort_order
    }

    USERS ||--o{ PERSONAL_ACCESS_TOKENS : "memiliki token"
```

> Semua tabel data (PROFILES, COURSES, PUBLICATIONS, BOOK_HKIS, PKM_PROJECTS,
> CERTIFICATIONS, AWARDS, ORGANIZATIONS, WORK_EXPERIENCES, PROJECTS) bersifat
> independen — tidak ada relasi FK antar tabel data. Data disatukan di level API.
