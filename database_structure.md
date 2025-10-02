# TALAS Database Structure and Relationships

## Database Tables Overview

The TALAS (Reading Assessment System) database consists of 9 main tables that work together to manage users, locations, educational content, and assessment data.

## Table Relationships Diagram

```
┌─────────────────┐
│     REGIONS     │
│                 │
│ • id (PK)       │
│ • name          │
│ • code          │
│ • description   │
│ • is_active     │
└─────────┬───────┘
          │
          │ 1:N
          ▼
┌─────────────────┐
│    DIVISIONS    │
│                 │
│ • id (PK)       │
│ • region_id (FK)│
│ • name          │
│ • code          │
│ • description   │
│ • is_active     │
└─────────┬───────┘
          │
          │ 1:N
          ▼
┌─────────────────┐
│    DISTRICTS    │
│                 │
│ • id (PK)       │
│ • division_id   │
│   (FK)          │
│ • name          │
│ • code          │
│ • description   │
│ • is_active     │
└─────────┬───────┘
          │
          │ 1:N
          ▼
┌─────────────────┐
│     SCHOOLS     │
│                 │
│ • id (PK)       │
│ • district_id   │
│   (FK)          │
│ • name          │
│ • code          │
│ • school_type   │
│ • address       │
│ • phone         │
│ • email         │
│ • principal_name│
│ • is_active     │
└─────────┬───────┘
          │
          │ 1:N
          ▼
┌─────────────────┐
│      USERS      │
│                 │
│ • id (PK)       │
│ • userid        │
│ • name          │
│ • email         │
│ • password      │
│ • role          │
│ • office        │
│ • profile_picture│
│ • school_id (FK)│
│ • division_id   │
│   (FK)          │
│ • district_id   │
│   (FK)          │
│ • terms_accepted_at│
└─────────┬───────┘
          │
          │ 1:N
          ▼
┌─────────────────┐
│   CLASS_ROOMS   │
│                 │
│ • id (PK)       │
│ • name          │
│ • grade_level   │
│ • section       │
│ • teacher_id    │
│   (FK)          │
│ • description   │
│ • is_active     │
└─────────┬───────┘
          │
          │ 1:N
          ▼
┌─────────────────┐
│    STUDENTS     │
│                 │
│ • id (PK)       │
│ • student_id    │
│ • first_name    │
│ • last_name     │
│ • class_room_id │
│   (FK)          │
│ • grade_level   │
│ • school_id (FK)│
│ • is_active     │
└─────────────────┘

┌─────────────────┐
│    LIBRARIES    │
│                 │
│ • id (PK)       │
│ • title         │
│ • description   │
│ • file_path     │
│ • file_name     │
│ • file_size     │
│ • file_type     │
│ • category      │
│ • grade_level   │
│ • uploaded_by   │
│   (FK)          │
│ • is_active     │
│ • reading_passage│
└─────────┬───────┘
          │
          │ 1:N
          ▼
┌─────────────────┐
│   QUESTIONS     │
│                 │
│ • id (PK)       │
│ • library_id    │
│   (FK)          │
│ • question      │
│ • option_a      │
│ • option_b      │
│ • option_c      │
│ • option_d      │
│ • correct_answer│
│ • explanation   │
│ • question_order│
└─────────────────┘

┌─────────────────┐
│  ASSESSMENTS    │
│                 │
│ • id (PK)       │
│ • user_id (FK)  │
│ • student_name  │
│ • grade_level   │
│ • assessment_type│
│ • score         │
│ • max_score     │
│ • percentage    │
│ • level         │
│ • notes         │
│ • assessment_date│
└─────────────────┘
```

## Key Relationships Explained

### 1. **Location Hierarchy (Geographic Structure)**
- **Regions** → **Divisions** → **Districts** → **Schools**
- This creates a 4-level geographic hierarchy
- Each level has a foreign key to its parent level
- Used for organizing the Philippine education system structure

### 2. **User Management**
- **Users** can be assigned to specific **Schools**, **Divisions**, or **Districts**
- Users have roles: `admin`, `teacher`, `school_coordinator`, `district_coordinator`, `division_coordinator`, `clmd_coordinator`
- Users can upload **Libraries** (reading materials)
- Users conduct **Reading Assessments**

### 3. **Educational Structure**
- **Teachers** (users with role 'teacher') create **Class Rooms**
- **Students** belong to **Class Rooms** and **Schools**
- **Class Rooms** are managed by specific **Teachers**

### 4. **Content Management**
- **Libraries** contain reading materials (PDFs, documents)
- **Libraries** have multiple **Questions** for assessments
- **Questions** are linked to specific **Libraries**

### 5. **Assessment System**
- **Reading Assessments** are conducted by **Users** (teachers)
- Assessments track student performance and scores
- Results are stored with detailed metrics

## Data Flow Example

1. **Admin** uploads a reading material to **Libraries**
2. **Admin** creates **Questions** for that library
3. **Teacher** creates a **Class Room** and adds **Students**
4. **Teacher** conducts **Reading Assessment** using the library
5. **Assessment** results are stored with student performance data
6. **Coordinators** can view aggregated data based on their location access

## Access Control

The system uses the location hierarchy for access control:
- **CLMD Coordinators**: Access to all Region 1 data
- **Division Coordinators**: Access to their division's data
- **District Coordinators**: Access to their district's data
- **School Coordinators**: Access to their school's data
- **Teachers**: Access to their class and students only

This structure ensures proper data isolation and hierarchical reporting capabilities.
