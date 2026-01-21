# Design Document

## Overview

The Bank Questions system is a sophisticated educational question management platform built on Laravel with Inertia.js and Vue 3. The system provides a comprehensive solution for creating, managing, and organizing educational questions across 17 different question types with rich media support and flexible data structures.

The architecture follows a modern full-stack approach where Laravel handles the backend API and data persistence, while Vue 3 with the Composition API manages the interactive frontend components. Inertia.js bridges the gap between backend and frontend, providing SPA-like user experience without the complexity of maintaining separate API endpoints.

Key architectural decisions include:
- JSON-based flexible data storage for question-specific configurations
- Dynamic Vue component loading for question type builders
- Role-based authorization with user ownership and admin override
- Rich media integration with centralized media management
- Soft deletion for data integrity and audit trails

## Architecture

### System Architecture

The system follows a layered architecture pattern:

```mermaid
graph TB
    subgraph "Frontend Layer"
        A[Vue 3 Components]
        B[Question Type Builders]
        C[Rich Text Editor]
        D[Media Management]
    end
    
    subgraph "Bridge Layer"
        E[Inertia.js]
    end
    
    subgraph "Backend Layer"
        F[Laravel Controllers]
        G[Eloquent Models]
        H[Authorization Middleware]
    end
    
    subgraph "Data Layer"
        I[MySQL Database]
        J[File Storage]
    end
    
    A --> E
    B --> E
    C --> E
    D --> E
    E --> F
    F --> G
    F --> H
    G --> I
    D --> J
```

### Component Architecture

The frontend uses a modular component architecture with dynamic loading:

```mermaid
graph LR
    A[QuestionForm] --> B[QuestionType Selector]
    A --> C[QuestionSetting]
    A --> D[Dynamic Builder Component]
    
    D --> E[MultipleChoiceBuilder]
    D --> F[FillBlankBuilder]
    D --> G[TrueFalseBuilder]
    D --> H[... 14 other builders]
    
    E --> I[RichTextEditor]
    F --> I
    G --> I
    
    I --> J[MediaFile Modal]
```

### Data Flow Architecture

```mermaid
sequenceDiagram
    participant U as User
    participant V as Vue Component
    participant I as Inertia.js
    participant C as Laravel Controller
    participant M as Eloquent Model
    participant D as Database
    
    U->>V: Create/Edit Question
    V->>V: Load Question Builder
    U->>V: Configure Question Data
    V->>V: Call getFormattedData()
    V->>I: Submit Form Data
    I->>C: HTTP Request
    C->>C: Authorize User
    C->>M: Create/Update Model
    M->>D: Persist Data
    D-->>M: Return Result
    M-->>C: Return Model
    C-->>I: Return Response
    I-->>V: Update Component
    V-->>U: Show Success/Error
```

## Components and Interfaces

### Backend Components

#### CommunityQuestionController
Primary controller handling CRUD operations for bank questions.

**Key Methods:**
- `index(Request $request)`: Lists questions with search/filter and pagination
- `create()`: Returns question creation form
- `edit(Question $question)`: Returns question edit form with authorization
- `store(Request $request)`: Creates new question with user ownership
- `update(Request $request, Question $question)`: Updates existing question with authorization

**Authorization Logic:**
- Non-admin users can only access their own questions
- Admin users can access all questions
- Ownership verification on edit/update operations

#### Question Model
Core Eloquent model representing questions with relationships and data casting.

**Key Features:**
- JSON casting for `question_data` and `correct_answer` fields
- Soft deletion support
- Computed `feature_image` attribute for image-type questions
- Instruction attribute cleaning (removes empty HTML)
- Relationships: subject, options, user, quiz

#### QuestionOption Model
Supporting model for questions requiring multiple options.

**Structure:**
- Belongs to Question
- Supports option_type, content, option_data (JSON), is_correct flag
- Ordered by order_index

### Frontend Components

#### QuestionForm (Main Component)
Central component orchestrating question creation and editing.

**Key Features:**
- Dynamic question type builder loading
- Media integration through toolbar actions
- Form state management with reactive data
- Save operation handling (create vs update)
- Navigation and user experience features

#### Question Type Builders
Specialized Vue components for each of the 17 question types.

**Common Interface:**
```typescript
interface QuestionBuilder {
  // Props
  initialData: {
    question_data: object;
    correct_answer: object;
    question_text: string;
  };
  
  // Methods
  getFormattedData(): {
    question_text: string;
    question_data: object;
    correct_answer: object;
  };
}
```

**Builder Registry:**
```javascript
const questionTypeBuilderComponents = {
  multiple_choice: MultipleChoiceQuestionBuilder,
  fill_blank: FillBlankQuestionBuilder,
  true_false: TrueFalseQuestionBuilder,
  matching: MatchingQuestionBuilder,
  matched_group: MatchGroupQuestionBuilder,
  unscramble_word: UnscrambleWordQuestionBuilder,
  select_number: SelectNumberQuestionBuilder,
  sort_numbers: SortNumbersQuestionBuilder,
  comparison: ComparisonQuestionBuilder,
  fill_sequence: FillSequenceQuestionBuilder,
  drag_drop: DragDropQuestionBuilder,
  image_selection: ImageSelectionQuestionBuilder,
  clock_interactive: ClockInteractiveQuestionBuilder,
  ordering: OrderingQuestionBuilder,
  calculation: CalculationQuestionBuilder,
  word_problem: WordProblemQuestionBuilder,
  interactive_coloring: InteractiveColoringQuestionBuilder
};
```

#### QuestionList Component
Displays paginated list of questions with search and filtering capabilities.

**Features:**
- Responsive table layout
- Search functionality with debounced input
- Question type filtering
- Pagination with query string preservation
- Media thumbnail display for image questions
- Empty state handling

### Interface Specifications

#### Question Data Structure
```typescript
interface Question {
  id: number;
  user_id: number;
  quiz_id?: number;
  question_text: string;
  instruction?: string;
  question_type: QuestionType;
  question_data: object; // Type-specific configuration
  correct_answer: object; // Type-specific answer structure
  content_type: 'text' | 'image' | 'audio' | 'video';
  points: number;
  order_index: number;
  level: 'easy' | 'medium' | 'hard';
  grade_level: 'grade_1' | 'grade_2' | ... | 'grade_12';
  subject_id?: number;
  created_at: string;
  updated_at: string;
  deleted_at?: string;
}

type QuestionType = 
  | 'multiple_choice' | 'true_false' | 'fill_blank' | 'matching'
  | 'matched_group' | 'unscramble_word' | 'select_number' 
  | 'sort_numbers' | 'comparison' | 'fill_sequence' | 'drag_drop'
  | 'image_selection' | 'clock_interactive' | 'ordering'
  | 'calculation' | 'word_problem' | 'interactive_coloring';
```

#### API Response Formats
```typescript
// Question List Response
interface QuestionListResponse {
  data: Question[];
  current_page: number;
  per_page: number;
  total: number;
  from: number;
  to: number;
  links: PaginationLink[];
}

// Question Create/Update Response
interface QuestionResponse {
  success: boolean;
  message: string;
  data: Question;
}
```

## Data Models

### Database Schema

#### questions Table
```sql
CREATE TABLE questions (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NULL,
  quiz_id BIGINT UNSIGNED NULL,
  question_text TEXT NOT NULL,
  instruction VARCHAR(255) NULL,
  question_type ENUM(...) NOT NULL,
  question_data JSON NULL,
  correct_answer JSON NOT NULL,
  content_type VARCHAR(255) DEFAULT 'text',
  points INTEGER DEFAULT 1,
  order_index INTEGER DEFAULT 0,
  level ENUM('easy', 'medium', 'hard') DEFAULT 'easy',
  grade_level ENUM('grade_1', ..., 'grade_12') NULL,
  subject_id BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE,
  FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE SET NULL,
  
  INDEX idx_user_id (user_id),
  INDEX idx_quiz_order (quiz_id, order_index),
  INDEX idx_question_type (question_type),
  INDEX idx_subject_id (subject_id),
  INDEX idx_grade_level (grade_level),
  INDEX idx_level (level)
);
```

#### question_options Table
```sql
CREATE TABLE question_options (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  question_id BIGINT UNSIGNED NOT NULL,
  option_type VARCHAR(255) NULL,
  content TEXT NULL,
  option_data JSON NULL,
  is_correct BOOLEAN DEFAULT FALSE,
  order_index INTEGER DEFAULT 0,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  
  FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE,
  
  INDEX idx_question_id (question_id),
  INDEX idx_order (question_id, order_index)
);
```

#### subjects Table
```sql
CREATE TABLE subjects (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  is_draft BOOLEAN DEFAULT FALSE,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);
```

### Data Relationships

```mermaid
erDiagram
    users ||--o{ questions : owns
    subjects ||--o{ questions : categorizes
    quizzes ||--o{ questions : contains
    questions ||--o{ question_options : has
    
    users {
        bigint id PK
        string name
        string email
        enum type
    }
    
    questions {
        bigint id PK
        bigint user_id FK
        bigint quiz_id FK
        text question_text
        string instruction
        enum question_type
        json question_data
        json correct_answer
        string content_type
        int points
        int order_index
        enum level
        enum grade_level
        bigint subject_id FK
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }
    
    question_options {
        bigint id PK
        bigint question_id FK
        string option_type
        text content
        json option_data
        boolean is_correct
        int order_index
    }
    
    subjects {
        bigint id PK
        string name
        string slug
        boolean is_draft
    }
    
    quizzes {
        bigint id PK
        string title
        text description
    }
```

### JSON Data Structures

#### Multiple Choice Question Data
```json
{
  "question_data": {
    "options": [
      {
        "id": "opt_1",
        "text": "Option A text",
        "media_type": "text|image|audio",
        "media_url": "optional_media_url"
      }
    ],
    "randomize_options": true,
    "allow_multiple": false
  },
  "correct_answer": {
    "selected_options": ["opt_1"]
  }
}
```

#### Fill Blank Question Data
```json
{
  "question_data": {
    "blank_count": 3,
    "case_sensitive": false,
    "accept_partial": true
  },
  "correct_answer": {
    "blanks": [
      {"value": "answer1", "alternatives": ["alt1", "alt2"]},
      {"value": "answer2", "alternatives": []},
      {"value": "answer3", "alternatives": ["alt3"]}
    ]
  }
}
```

#### Matching Question Data
```json
{
  "question_data": {
    "left_items": [
      {"id": "left_1", "content": "Item 1", "media_type": "text"}
    ],
    "right_items": [
      {"id": "right_1", "content": "Match 1", "media_type": "text"}
    ],
    "randomize_items": true
  },
  "correct_answer": {
    "matches": [
      {"left": "left_1", "right": "right_1"}
    ]
  }
}
```

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system—essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

Now I need to analyze the acceptance criteria to determine which ones are testable as properties. Let me use the prework tool:

### Property Reflection

After analyzing all acceptance criteria, I identified several areas of redundancy that need consolidation:

**Redundant Properties to Consolidate:**
- Requirements 1.2, 2.2, and 9.1 all test question type to builder mapping → Combine into one comprehensive property
- Requirements 4.1 and 4.2 both test JSON serialization/deserialization → Combine into round-trip property  
- Requirements 2.1 and 13.1 both test question type validation → Combine into one property
- Requirements 9.2 and 14.2 both test builder component props → Combine into one property
- Requirements 15.2 and 4.2 both test JSON casting → Already covered by round-trip property
- Requirements 5.2 and 5.3 both test ownership authorization → Combine into one comprehensive property
- Requirements 7.4 and 13.4 both test grade level validation → Combine into one property
- Requirements 7.5 and 13.5 both test difficulty level validation → Combine into one property

**Properties Providing Unique Value (Keep Separate):**
- Authorization properties (5.1, 5.4, 5.5) test different aspects: filtering, admin access, and error handling
- Search properties (6.1, 6.2, 6.4) test different search mechanisms
- Media properties (3.2, 16.2, 16.4) test different aspects of media handling
- Validation properties (4.3, 13.2, 13.3) test different validation rules

### Correctness Properties

Based on the prework analysis and property reflection, here are the consolidated correctness properties:

**Property 1: Question Type Builder Mapping**
*For any* valid question type, the system should load the corresponding Vue builder component and provide the correct interface
**Validates: Requirements 1.2, 2.2, 9.1**

**Property 2: Question Data Round-Trip Consistency**  
*For any* valid question object, serializing to JSON and then deserializing should produce an equivalent object with question_data and correct_answer as arrays
**Validates: Requirements 4.1, 4.2, 15.2**

**Property 3: Question Type Validation**
*For any* question creation or update operation, the system should accept only the 17 supported question types and reject all others
**Validates: Requirements 2.1, 13.1**

**Property 4: User Ownership Assignment**
*For any* question creation operation, the system should assign the current authenticated user as the owner (user_id)
**Validates: Requirements 1.4**

**Property 5: Required Field Validation**
*For any* question creation or update, the system should validate that question_text, question_type, and correct_answer are present and non-empty
**Validates: Requirements 4.3**

**Property 6: Question Data Schema Validation**
*For any* question save operation, the system should validate that question_data and correct_answer conform to the selected question type's expected schema
**Validates: Requirements 2.3**

**Property 7: User Authorization Filtering**
*For any* non-admin user, the question list should contain only questions where user_id matches the current user's ID
**Validates: Requirements 5.1**

**Property 8: Ownership Authorization**
*For any* question edit or update attempt, the system should verify that the user is either the owner or an admin before allowing the operation
**Validates: Requirements 5.2, 5.3**

**Property 9: Admin Access Privilege**
*For any* admin user, the system should allow access to all questions regardless of the user_id field
**Validates: Requirements 5.4**

**Property 10: Unauthorized Access Rejection**
*For any* unauthorized access attempt to a question, the system should return a 403 Unauthorized response
**Validates: Requirements 5.5**

**Property 11: Search Functionality**
*For any* search query, the system should return questions where the query appears as a substring in either question_text or instruction fields
**Validates: Requirements 6.1**

**Property 12: Question Type Filtering**
*For any* question type filter, the system should return only questions where question_type matches the selected type
**Validates: Requirements 6.2**

**Property 13: Default Question Ordering**
*For any* question list request without search criteria, the system should return questions ordered by updated_at in descending order
**Validates: Requirements 6.4**

**Property 14: Soft Deletion Behavior**
*For any* question deletion operation, the system should set deleted_at timestamp rather than removing the record, and deleted questions should not appear in normal queries
**Validates: Requirements 4.5**

**Property 15: Nullable Field Support**
*For any* question creation or update, the system should accept null values for quiz_id, subject_id, and instruction fields
**Validates: Requirements 4.4**

**Property 16: Subject Relationship Loading**
*For any* question with a subject_id, displaying the question should include the associated subject information through the relationship
**Validates: Requirements 7.2, 7.3**

**Property 17: Grade Level Validation**
*For any* question with grade_level specified, the system should accept only values from grade_1 through grade_12 and reject all others
**Validates: Requirements 7.4, 13.4**

**Property 18: Difficulty Level Validation**
*For any* question with level specified, the system should accept only 'easy', 'medium', or 'hard', with 'easy' as the default when not specified
**Validates: Requirements 7.5, 13.5**

**Property 19: Media Content Type Assignment**
*For any* media insertion operation, the system should set the appropriate content_type field and store the media reference correctly
**Validates: Requirements 3.2**

**Property 20: Question Display Content Completeness**
*For any* question in the list view, the display should include question ID, content preview, subject, question type, and last updated date
**Validates: Requirements 8.3**

**Property 21: Builder Component Interface Consistency**
*For any* question builder component, it should implement getFormattedData method returning question_text, question_data, and correct_answer
**Validates: Requirements 9.3, 14.1**

**Property 22: Builder Component Props**
*For any* builder component loading, the system should pass question_data, correct_answer, and question_text as initial props
**Validates: Requirements 9.2, 14.2**

**Property 23: Component Registry Mapping**
*For any* question type, there should be exactly one corresponding builder component registered in the component registry
**Validates: Requirements 14.3**

**Property 24: API Response Completeness**
*For any* successful question creation, the API response should include the complete question object with generated ID and all computed attributes
**Validates: Requirements 15.1, 15.4, 15.5**

**Property 25: JSON Structure Validation**
*For any* question save operation, the system should ensure question_data and correct_answer are valid JSON structures
**Validates: Requirements 13.2**

**Property 26: Referential Integrity Validation**
*For any* question with subject_id specified, the system should validate that the subject exists in the subjects table
**Validates: Requirements 13.3**

**Property 27: Question Options Ordering**
*For any* question with associated options, the options should be loaded and ordered by order_index in ascending order
**Validates: Requirements 11.1**

**Property 28: Options Data Model Support**
*For any* question option creation, the system should support and properly store option_type, content, option_data (JSON), is_correct flag, and order_index
**Validates: Requirements 11.2**

**Property 29: Cascade Deletion Integrity**
*For any* question deletion, all associated options should be automatically deleted to maintain referential integrity
**Validates: Requirements 11.4**

**Property 30: Options Referential Integrity**
*For any* option update operation, the system should maintain referential integrity with the parent question
**Validates: Requirements 11.5**

**Property 31: Instruction Attribute Cleaning**
*For any* question with empty or whitespace-only instruction, the instruction attribute should return null
**Validates: Requirements 12.1**

**Property 32: Feature Image Attribute Logic**
*For any* question, the feature_image attribute should return a Storage URL when content_type is 'image' and null otherwise
**Validates: Requirements 12.3**

**Property 33: Content Formatting Preservation**
*For any* question text processing, the system should preserve formatting and embedded media references
**Validates: Requirements 12.5**

**Property 34: Media Modal Consistency**
*For any* question builder supporting media insertion, the system should provide separate modals for images, audio, and video
**Validates: Requirements 16.1**

**Property 35: Media Selection Integration**
*For any* media selection in a builder, the system should insert the appropriate HTML or reference into the content and handle the callback correctly
**Validates: Requirements 16.2, 16.4**

**Property 36: Option-Level Media Support**
*For any* builder supporting option-level media, the system should provide individual media modals for each option
**Validates: Requirements 16.3**

**Property 37: Rich Text Editor Integration**
*For any* rich text editor usage, the system should provide toolbar actions for media insertion that integrate with the media selection system
**Validates: Requirements 16.5**

**Property 38: Builder Media Toolbar Consistency**
*For any* builder component rendering, the system should provide consistent media insertion capabilities through toolbar actions
**Validates: Requirements 9.4, 14.5**

**Property 39: Component Re-rendering on Type Change**
*For any* question type change, the system should re-render the builder component with the new type's interface
**Validates: Requirements 9.5**

**Property 40: AJAX Response Format**
*For any* AJAX update request, the system should return JSON response with success status and updated question data
**Validates: Requirements 10.2, 10.3**

## Error Handling

The system implements comprehensive error handling across multiple layers:

### Backend Error Handling

**Authorization Errors:**
- 403 Unauthorized responses for ownership violations
- Proper error messages for admin privilege requirements
- Graceful handling of missing user context

**Validation Errors:**
- JSON schema validation for question_data and correct_answer
- Enum validation for question_type, grade_level, and level fields
- Required field validation with descriptive error messages
- Foreign key constraint validation for subject_id references

**Database Errors:**
- Soft deletion to prevent cascade failures
- Transaction rollback for data integrity issues
- Graceful handling of constraint violations

### Frontend Error Handling

**Component Loading Errors:**
- Fallback handling for missing question type builders
- Error boundaries for dynamic component failures
- Graceful degradation when builders fail to load

**Media Handling Errors:**
- Upload failure notifications
- Invalid media type rejection
- Storage quota exceeded handling

**Form Validation Errors:**
- Real-time validation feedback
- Field-level error display
- Form submission prevention for invalid data

### API Error Handling

**HTTP Error Responses:**
- Standardized error response format
- Appropriate HTTP status codes
- Detailed error messages for debugging

**Network Error Handling:**
- Retry mechanisms for transient failures
- Offline state detection and handling
- Timeout handling for long-running operations

## Testing Strategy

The testing strategy employs a dual approach combining unit tests for specific scenarios with property-based tests for comprehensive validation.

### Property-Based Testing

**Test Configuration:**
- Minimum 100 iterations per property test
- Use Laravel's built-in testing framework with PHPUnit
- Implement custom generators for question data structures
- Tag each test with feature and property references

**Property Test Implementation:**
Each correctness property will be implemented as a property-based test using the following pattern:

```php
/**
 * Feature: bank-questions, Property 1: Question Type Builder Mapping
 * @test
 */
public function test_question_type_builder_mapping()
{
    $this->forAll(Generator::elements($this->supportedQuestionTypes()))
        ->then(function ($questionType) {
            $response = $this->get("/bank-questions/create?type={$questionType}");
            
            $response->assertOk();
            $response->assertInertia(fn ($page) => 
                $page->component('Community/Questions/QuestionForm')
                     ->has('questionTypeBuilderComponent')
            );
        });
}
```

**Generator Patterns:**
- Question type generators for all 17 supported types
- Valid question data generators for each question type
- User role generators (admin vs regular users)
- Media content generators for different content types
- Grade level and difficulty level generators

### Unit Testing

**Specific Test Cases:**
- Empty state display when no questions exist
- Pagination display with exactly 15 questions per page
- Image thumbnail display for image content_type questions
- Navigation button functionality
- Media modal integration
- Form submission workflows

**Integration Testing:**
- Complete question creation workflows
- Authorization middleware integration
- Database relationship loading
- File storage integration
- Inertia.js response handling

**Edge Case Testing:**
- Malformed JSON in question_data fields
- Invalid question type submissions
- Unauthorized access attempts
- Missing required fields
- Null value handling for optional fields

### Frontend Testing

**Vue Component Testing:**
- Question builder component interfaces
- Dynamic component loading
- Props passing and validation
- Event handling and callbacks
- Media integration workflows

**End-to-End Testing:**
- Complete question management workflows
- Search and filtering functionality
- Pagination and navigation
- Media upload and insertion
- Form validation and submission

The testing strategy ensures comprehensive coverage while maintaining focus on the most critical system behaviors through property-based validation of universal correctness properties.