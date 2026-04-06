# Database Schema Documentation - منصة تعليمية

📋 **Overview**
This document describes the complete database schema for the Educational Platform based on SRS requirements and dashboard designs.

- **Total Tables:** 20
- **Database:** MySQL/PostgreSQL
- **Framework:** Laravel
- **Authentication Model:** Single users table with role field (teacher/student), with separate profile tables.

---

## 1. Users & Authentication

### Table: users
Base user accounts for authentication (both teachers and students).

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, auto | Unique identifier |
| name | string(255) | required | Full name |
| email | string(255) | unique, required | Email address |
| password | string(255) | required | Hashed password |
| role | enum | required | teacher, student, admin |
| phone | string(20) | nullable | Contact phone |
| avatar | string(255) | nullable | Profile image |
| is_active | boolean | default: true | Account status |
| email_verified_at | timestamp | nullable | Email verification |
| remember_token | string(100) | nullable | Remember me |
| created_at | timestamp | auto | Creation time |
| updated_at | timestamp | auto | Last update |

**Indexes:** email (unique)

---

### Table: teacher_profiles
Additional teacher profile data.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, auto | Unique identifier |
| user_id | bigint | FK → users.id, unique | Linked user |
| specialty | string(255) | nullable | Teaching specialty |
| bio | text | nullable | Teacher biography |
| created_at | timestamp | auto | Creation time |
| updated_at | timestamp | auto | Last update |

**Relationships:** user_id → users.id (1:1), only for users with role='teacher'

---

### Table: student_profiles
Additional student profile data.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, auto | Unique identifier |
| user_id | bigint | FK → users.id, unique | Linked user |
| grade_id | bigint | FK → grades.id | Current grade |
| parent_phone | string(20) | nullable | Parent contact |
| birth_date | date | nullable | Date of birth |
| gender | enum | nullable | male, female |
| created_at | timestamp | auto | Creation time |
| updated_at | timestamp | auto | Last update |

**Relationships:**
- user_id → users.id (1:1), only for users with role='student'
- grade_id → grades.id (N:1)

---

## 2. Educational Structure

### Table: stages
Educational stages (Primary, Middle, Secondary).

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, auto | Unique identifier |
| name | string(100) | required | Stage name (ابتدائي, إعدادي, ثانوي) |
| slug | string(100) | unique, required | URL-friendly |
| description | text | nullable | Description |
| order_index | int | default: 0 | Sort order |
| is_active | boolean | default: true | Status |
| created_at | timestamp | auto | Creation |

**Indexes:** slug (unique)

---

### Table: grades
Grades within each stage.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, auto | Unique identifier |
| stage_id | bigint | FK → stages.id, required | Parent stage |
| name | string(100) | required | Grade name (أولى, ثانية...) |
| slug | string(100) | unique, required | URL-friendly |
| description | text | nullable | Description |
| order_index | int | default: 0 | Sort order |
| is_active | boolean | default: true | Status |
| created_at | timestamp | auto | Creation |

**Relationships:** stage_id → stages.id (N:1)
**Indexes:** slug (unique)

---

### Table: subjects
Academic subjects for each grade.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, auto | Unique identifier |
| grade_id | bigint | FK → grades.id, required | Parent grade |
| name | string(100) | required | Subject name (رياضيات...) |
| slug | string(100) | required | URL-friendly |
| icon | string(50) | nullable | Material icon |
| color | string(50) | nullable | UI color |
| description | text | nullable | Description |
| is_active | boolean | default: true | Status |
| created_at | timestamp | auto | Creation |
| updated_at | timestamp | auto | Last update |

**Relationships:** grade_id → grades.id (N:1)
**Indexes:** [grade_id, slug] (unique)

---

## 3. Courses & Content

### Table: courses
Courses for each subject (Basic, Revision, Intensive).

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, auto | Unique identifier |
| subject_id | bigint | FK → subjects.id, required | Parent subject |
| teacher_id | bigint | FK → users.id, required | Course teacher |
| name | string(255) | required | Course name |
| slug | string(255) | required | URL-friendly |
| description | text | nullable | Description |
| type | enum | default: 'basic' | basic, revision, intensive |
| price | decimal(10,2) | default: 0 | Price |
| duration_days | int | default: 30 | Duration in days |
| lessons_count | int | default: 0 | Lesson count |
| thumbnail | string(255) | nullable | Course image |
| is_active | boolean | default: true | Status |
| created_at | timestamp | auto | Creation |
| updated_at | timestamp | auto | Last update |

**Relationships:**
- subject_id → subjects.id (N:1)
- teacher_id → users.id (N:1, where role='teacher')
**Indexes:** [subject_id, slug] (unique)

---

### Table: units
Course units/modules.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, auto | Unique identifier |
| course_id | bigint | FK → courses.id, required | Parent course |
| name | string(255) | required | Unit name |
| description | text | nullable | Description |
| order_index | int | default: 0 | Sort order |
| is_active | boolean | default: true | Status |
| created_at | timestamp | auto | Creation |
| updated_at | timestamp | auto | Last update |

**Relationships:** course_id → courses.id (N:1)

---

### Table: lessons
Individual lessons with video and PDF.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, auto | Unique identifier |
| unit_id | bigint | FK → units.id, required | Parent unit |
| title | string(255) | required | Lesson title |
| description | text | nullable | Description |
| video_url | string(500) | nullable | Video URL |
| video_duration | string(10) | nullable | Duration |
| pdf_file | string(255) | nullable | PDF file |
| notes | text | nullable | Notes |
| order_index | int | default: 0 | Sort order |
| is_free | boolean | default: false | Free preview |
| is_active | boolean | default: true | Status |
| created_at | timestamp | auto | Creation |
| updated_at | timestamp | auto | Last update |

**Relationships:** unit_id → units.id (N:1)

---

### Table: lesson_progress
Student progress tracking.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, auto | Unique identifier |
| student_id | bigint | FK → users.id, required | Student user |
| lesson_id | bigint | FK → lessons.id, required | Lesson |
| is_completed | boolean | default: false | Completed |
| watch_time_seconds | int | default: 0 | Watch time |
| completed_at | timestamp | nullable | Completion time |
| created_at | timestamp | auto | Creation |
| updated_at | timestamp | auto | Last update |

**Relationships:**
- student_id → users.id (N:1, where role='student')
- lesson_id → lessons.id (N:1)
**Indexes:** [student_id, lesson_id] (unique)

---

## 4. Exam System

### Table: exams
Exams and quizzes.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, auto | Unique identifier |
| course_id | bigint | FK → courses.id, required | Parent course |
| teacher_id | bigint | FK → users.id, required | Exam creator |
| title | string(255) | required | Exam title |
| description | text | nullable | Description |
| type | enum | default: 'manual' | manual, ai_generated |
| duration_minutes | int | default: 30 | Duration |
| total_marks | int | default: 100 | Total marks |
| passing_marks | int | default: 50 | Passing marks |
| questions_count | int | default: 0 | Question count |
| status | enum | default: 'draft' | draft, published, closed |
| starts_at | timestamp | nullable | Start time |
| ends_at | timestamp | nullable | End time |
| allow_multiple_attempts | boolean | default: false | Multiple attempts |
| show_results_immediately | boolean | default: true | Show results |
| is_active | boolean | default: true | Status |
| created_at | timestamp | auto | Creation |
| updated_at | timestamp | auto | Last update |

**Relationships:**
- course_id → courses.id (N:1)
- teacher_id → users.id (N:1, where role='teacher')

---

### Table: questions
Exam questions.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, auto | Unique identifier |
| exam_id | bigint | FK → exams.id, required | Parent exam |
| question_text | text | required | Question text |
| question_type | enum | default: 'multiple_choice' | multiple_choice, true_false, essay |
| options | json | nullable | Answer options |
| correct_answer | text | nullable | Correct answer |
| points | int | default: 10 | Points |
| explanation | text | nullable | Explanation |
| order_index | int | default: 0 | Sort order |
| is_active | boolean | default: true | Status |
| created_at | timestamp | auto | Creation |
| updated_at | timestamp | auto | Last update |

**Relationships:** exam_id → exams.id (N:1)

---

### Table: exam_attempts
Student exam attempts.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, auto | Unique identifier |
| exam_id | bigint | FK → exams.id, required | Exam |
| student_id | bigint | FK → users.id, required | Student |
| started_at | timestamp | required | Start time |
| submitted_at | timestamp | nullable | Submission time |
| time_spent_minutes | int | default: 0 | Time spent |
| score | int | nullable | Score |
| percentage | decimal(5,2) | nullable | Percentage |
| status | enum | default: 'in_progress' | in_progress, submitted, graded |
| is_passed | boolean | nullable | Passed |
| teacher_notes | text | nullable | Notes |
| created_at | timestamp | auto | Creation |
| updated_at | timestamp | auto | Last update |

**Relationships:**
- exam_id → exams.id (N:1)
- student_id → users.id (N:1, where role='student')
**Indexes:** [exam_id, student_id] (unique)

---

### Table: student_answers
Individual student answers.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, auto | Unique identifier |
| attempt_id | bigint | FK → exam_attempts.id, required | Attempt |
| question_id | bigint | FK → questions.id, required | Question |
| answer_text | text | nullable | Answer |
| is_correct | boolean | nullable | Correct |
| points_earned | int | default: 0 | Points |
| ai_feedback | text | nullable | AI feedback |
| created_at | timestamp | auto | Creation |
| updated_at | timestamp | auto | Last update |

**Relationships:**
- attempt_id → exam_attempts.id (N:1)
- question_id → questions.id (N:1)
**Indexes:** [attempt_id, question_id] (unique)

---

## 5. Payments & Subscriptions

### Table: subscriptions
Student course subscriptions.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, auto | Unique identifier |
| student_id | bigint | FK → users.id, required | Subscriber |
| course_id | bigint | FK → courses.id, required | Course |
| start_date | date | required | Start date |
| end_date | date | required | End date |
| amount | decimal(10,2) | required | Amount paid |
| status | enum | default: 'pending' | active, expired, cancelled, pending |
| auto_renew | boolean | default: false | Auto-renew |
| cancelled_at | timestamp | nullable | Cancelled time |
| created_at | timestamp | auto | Creation |
| updated_at | timestamp | auto | Last update |

**Relationships:**
- student_id → users.id (N:1, where role='student')
- course_id → courses.id (N:1)
**Indexes:** [student_id, course_id] (unique)

---

### Table: payments
Payment transactions.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, auto | Unique identifier |
| subscription_id | bigint | FK → subscriptions.id, required | Subscription |
| amount | decimal(10,2) | required | Amount |
| currency | string(3) | default: 'EGP' | Currency |
| payment_method | enum | default: 'card' | card, wallet, bank_transfer, cash |
| status | enum | default: 'pending' | pending, completed, failed, refunded |
| transaction_id | string(255) | nullable | Gateway transaction ID |
| gateway_response | text | nullable | Gateway response |
| paid_at | timestamp | nullable | Paid time |
| failed_at | timestamp | nullable | Failed time |
| failure_reason | text | nullable | Failure reason |
| created_at | timestamp | auto | Creation |
| updated_at | timestamp | auto | Last update |

**Relationships:** subscription_id → subscriptions.id (N:1)

---

### Table: coupons
Discount coupons.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, auto | Unique identifier |
| code | string(50) | unique, required | Coupon code |
| type | enum | default: 'percentage' | percentage, fixed |
| value | decimal(10,2) | required | Discount value |
| max_discount | decimal(10,2) | nullable | Max discount |
| max_uses | int | nullable | Max uses |
| used_count | int | default: 0 | Used count |
| valid_from | date | required | Valid from |
| valid_until | date | required | Valid until |
| is_active | boolean | default: true | Status |
| created_at | timestamp | auto | Creation |
| updated_at | timestamp | auto | Last update |

**Indexes:** code (unique)

---

## 6. AI System & Notifications

### Table: ai_conversations
Student-AI chat sessions.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, auto | Unique identifier |
| student_id | bigint | FK → users.id, required | Student |
| lesson_id | bigint | FK → lessons.id, nullable | Related lesson |
| title | string(255) | nullable | Conversation title |
| status | enum | default: 'active' | active, closed |
| created_at | timestamp | auto | Creation |
| updated_at | timestamp | auto | Last update |

**Relationships:**
- student_id → users.id (N:1, where role='student')
- lesson_id → lessons.id (N:1, nullable)

---

### Table: ai_messages
Chat messages.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, auto | Unique identifier |
| conversation_id | bigint | FK → ai_conversations.id, required | Conversation |
| role | enum | required | user, assistant |
| content | text | required | Message |
| metadata | json | nullable | AI metadata |
| created_at | timestamp | auto | Creation |

**Relationships:** conversation_id → ai_conversations.id (N:1)

---

### Table: notifications
System notifications.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, auto | Unique identifier |
| user_id | bigint | FK → users.id, required | Recipient |
| title | string(255) | required | Title |
| message | text | required | Message |
| type | enum | default: 'info' | info, success, warning, error |
| action_url | string(500) | nullable | Action link |
| is_read | boolean | default: false | Read status |
| read_at | timestamp | nullable | Read time |
| created_at | timestamp | auto | Creation |

**Relationships:** user_id → users.id (N:1)

---

## Entity Relationships

### One-to-One (1:1)
| Entity A | Entity B | Description |
|----------|----------|-------------|
| users (role=teacher) | teacher_profiles | One teacher profile per teacher user |
| users (role=student) | student_profiles | One student profile per student user |

### One-to-Many (1:N)
| Parent | Child | Description |
|--------|-------|-------------|
| stages | grades | Stage has multiple grades |
| grades | subjects | Grade has multiple subjects |
| grades | student_profiles | Grade has multiple students |
| subjects | courses | Subject has multiple courses |
| users (teachers) | courses | Teacher creates multiple courses |
| users (teachers) | exams | Teacher creates multiple exams |
| courses | units | Course has multiple units |
| courses | exams | Course has multiple exams |
| courses | subscriptions | Course has multiple subscriptions |
| units | lessons | Unit has multiple lessons |
| lessons | lesson_progress | Lesson tracked by multiple students |
| lessons | ai_conversations | Lesson has multiple conversations |
| users (students) | lesson_progress | Student tracks multiple lessons |
| users (students) | exam_attempts | Student attempts multiple exams |
| users (students) | subscriptions | Student has multiple subscriptions |
| users (students) | ai_conversations | Student has multiple chats |
| exams | questions | Exam has multiple questions |
| exams | exam_attempts | Exam has multiple attempts |
| exam_attempts | student_answers | Attempt has multiple answers |
| questions | student_answers | Question has multiple answers |
| subscriptions | payments | Subscription has multiple payments |
| ai_conversations | ai_messages | Conversation has multiple messages |
| users | notifications | User receives multiple notifications |

### Many-to-Many (N:M)
| Entity A | Entity B | Junction Table |
|----------|----------|----------------|
| users (students) | courses | subscriptions |

---

## Laravel Authentication Configuration

```php
// config/auth.php
'guards' => [
    'web' => [
        'driver' => 'session',
        'provider' => 'users',
    ],
],

'providers' => [
    'users' => [
        'driver' => 'eloquent',
        'model' => App\Models\User::class,
    ],
],
```

**Role-based authorization using Gates/Policies:**
- `role:teacher` - for teacher-only routes
- `role:student` - for student-only routes
- `role:admin` - for admin-only routes

---

*Generated based on SRS and Dashboard Design Document*
