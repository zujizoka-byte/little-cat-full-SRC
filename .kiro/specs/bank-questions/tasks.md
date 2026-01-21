# Implementation Plan: Bank Questions Feature

## Overview

This implementation plan covers the remaining work needed to complete the bank-questions feature. Based on analysis of the current codebase, most core functionality is already implemented including all 17 question type builders, CRUD operations, database schema, and Vue components. The remaining tasks focus on validation, testing, UI enhancements, and advanced features.

## Current Implementation Status

✅ **COMPLETED:**
- All 17 question type builders implemented and working
- Question and QuestionOption models with relationships and JSON casting
- CommunityQuestionController with full CRUD operations
- Database migrations for questions and question_options tables
- QuestionForm component with dynamic builder loading
- QuestionList component with search, filtering, and pagination
- Authorization logic for user ownership and admin privileges
- Soft deletion support
- Rich media integration framework
- All routes configured and working

⚠️ **NEEDS COMPLETION:**
- Validation rules and error handling
- Property-based tests (40 tests defined)
- Complete question type filter dropdown (only 6 of 17 shown)
- Subject and grade level selection in forms
- Advanced features and optimizations

## Tasks

- [x] 1. Set up core data models and database structure
  - ✅ Question model with JSON casting, relationships, soft deletion, computed attributes
  - ✅ QuestionOption model with proper relationships and JSON casting
  - ✅ Database migrations for questions and question_options tables with all required fields
  - ✅ Subject model relationships configured
  - _Requirements: 4.1, 4.2, 4.4, 11.1, 11.2, 13.2_

- [x] 2. Implement core question CRUD operations
  - ✅ CommunityQuestionController with all methods (index, create, edit, store, update)
  - ✅ Authorization logic for user ownership and admin privileges
  - ✅ Search and filtering functionality with query parameter handling
  - ✅ Pagination with 15 items per page
  - ✅ Proper Inertia.js response handling
  - _Requirements: 5.1, 5.2, 5.3, 5.4, 6.1, 6.2, 6.4, 8.1_

- [ ] 3. Add comprehensive validation and error handling
  - [ ] 3.1 Create CommunityQuestionRequest validation class
    - Implement question type validation for all 17 supported types
    - Add required field validation for question_text, question_type, correct_answer
    - Implement JSON schema validation for question_data and correct_answer
    - Add grade level enum validation (kindergarten, grade_1 through grade_12)
    - Add difficulty level validation (easy, medium, hard) with default
    - Add subject_id foreign key validation
    - _Requirements: 2.1, 4.3, 7.4, 7.5, 13.1, 13.2, 13.3, 13.4, 13.5_

  - [ ] 3.2 Add validation error handling to QuestionForm component
    - Display validation errors in the form
    - Handle API error responses gracefully
    - Add client-side validation feedback
    - _Requirements: 14.1_

- [x] 4. Implement Question model features and relationships
  - ✅ JSON casting for question_data and correct_answer fields
  - ✅ Soft deletion functionality
  - ✅ Feature_image computed attribute logic
  - ✅ Instruction attribute cleaning logic
  - ✅ Relationships with User, Subject, QuestionOption models
  - _Requirements: 4.1, 4.2, 4.5, 7.2, 11.1, 12.1, 12.3_

- [x] 5. Create Vue 3 question management interface
  - ✅ QuestionList component with responsive table layout
  - ✅ Debounced search functionality
  - ✅ Pagination with query string preservation
  - ✅ Empty state handling and create question link
  - _Requirements: 6.1, 6.2, 6.3, 6.5, 8.1, 8.2, 8.3, 8.4, 8.5_

- [x] 6. Complete UI enhancements and missing features
  - [x] 6.1 Complete question type filter dropdown in QuestionList
    - Add all 17 question types to the filter dropdown (currently only shows 6)
    - Add proper Vietnamese labels for all question types
    - _Requirements: 6.2_

  - [x] 6.2 Add subject and grade level selection to QuestionForm
    - Add subject dropdown with data from subjects table
    - Add grade level dropdown with all supported levels
    - Add difficulty level selection with default to 'easy'
    - _Requirements: 7.1, 7.4, 7.5_

  - [x] 6.3 Add additional filters to QuestionList
    - Add subject filter dropdown
    - Add grade level filter dropdown
    - Add difficulty level filter dropdown
    - _Requirements: 7.2, 7.3_

- [x] 7. Implement dynamic question type builder system
  - ✅ QuestionForm component with dynamic builder loading using markRaw
  - ✅ Question type selector in header
  - ✅ Save functionality with getFormattedData pattern
  - ✅ Navigation features (back button, help button)
  - ✅ Handles both create and update workflows
  - ✅ All 17 question type builders implemented and registered
  - _Requirements: 1.1, 1.2, 1.5, 9.1, 9.5, 17.1, 17.2, 17.3, 17.4_

- [-] 8. Write property-based tests for core functionality
  - [-] 8.1 Write property test for user ownership assignment
    - **Property 4: User Ownership Assignment**
    - **Validates: Requirements 1.4**

  - [ ]* 8.2 Write property test for authorization filtering
    - **Property 7: User Authorization Filtering**
    - **Validates: Requirements 5.1**

  - [ ]* 8.3 Write property test for ownership authorization
    - **Property 8: Ownership Authorization**
    - **Validates: Requirements 5.2, 5.3**

  - [ ]* 8.4 Write property test for question type validation
    - **Property 3: Question Type Validation**
    - **Validates: Requirements 2.1, 13.1**

  - [ ]* 8.5 Write property test for required field validation
    - **Property 5: Required Field Validation**
    - **Validates: Requirements 4.3**

  - [ ]* 8.6 Write property test for JSON data round-trip consistency
    - **Property 2: Question Data Round-Trip Consistency**
    - **Validates: Requirements 4.1, 4.2, 15.2**

  - [ ]* 8.7 Write property test for soft deletion behavior
    - **Property 14: Soft Deletion Behavior**
    - **Validates: Requirements 4.5**

  - [ ]* 8.8 Write property test for nullable field support
    - **Property 15: Nullable Field Support**
    - **Validates: Requirements 4.4**

  - [ ] 8.9 Write property test for instruction attribute cleaning
    - **Property 31: Instruction Attribute Cleaning**
    - **Validates: Requirements 12.1**

  - [ ]* 8.10 Write property test for search functionality
    - **Property 11: Search Functionality**
    - **Validates: Requirements 6.1**

  - [ ]* 8.11 Write property test for question type filtering
    - **Property 12: Question Type Filtering**
    - **Validates: Requirements 6.2**

- [ ] 9. Implement advanced features and optimizations
  - [ ] 9.1 Add eager loading optimization to prevent N+1 queries
    - Optimize question list queries with proper eager loading
    - Add database indexes for common query patterns
    - _Requirements: Performance optimization_

  - [ ] 9.2 Implement MediaFile component for centralized media management
    - Create reusable MediaFile component for media selection
    - Integrate with existing media insertion in question builders
    - Handle file upload validation and storage
    - _Requirements: 3.1, 3.2, 3.4_

  - [ ] 9.3 Add content type handling and feature image logic refinement
    - Improve content_type assignment based on media insertion
    - Refine feature_image computed attribute logic
    - Handle media rendering in question display components
    - _Requirements: 3.2, 3.3, 3.5, 12.2, 12.3_

- [ ] 10. Write comprehensive unit tests for specific scenarios
  - [ ]* 10.1 Write unit tests for UI-specific behaviors
    - Test empty state display when no questions exist
    - Test pagination display with exactly 15 questions per page
    - Test image thumbnail display for image content_type questions
    - Test navigation button functionality and routing
    - Test form submission workflows and redirects
    - _Requirements: 1.1, 1.5, 3.1, 3.3, 3.5, 6.3, 6.5, 8.1, 8.2, 8.4, 8.5, 10.1, 10.4, 10.5, 17.1, 17.2, 17.3, 17.4_

  - [ ]* 10.2 Write integration tests for complete workflows
    - Test complete question creation workflow from start to finish
    - Test question editing workflow with different question types
    - Test search and filtering with various combinations
    - Test media upload and insertion workflows
    - Test authorization scenarios with different user roles
    - _Requirements: Multiple workflow requirements_

- [ ] 11. Final integration and system validation
  - [ ] 11.1 Verify all 17 question types work end-to-end
    - Test each question type builder saves and loads correctly
    - Verify question_data and correct_answer structures for each type
    - Test media integration across all question types
    - _Requirements: All question type requirements_

  - [ ] 11.2 Performance optimization and final validation
    - Implement eager loading to prevent N+1 queries
    - Optimize Vue component loading and rendering
    - Add proper indexing for database queries
    - Validate all property tests pass with 100+ iterations
    - _Requirements: Performance and optimization_

- [ ] 12. Final checkpoint - Complete system validation
  - Ensure all tests pass, ask the user if questions arise.
    - Implement question type selector in header
    - Add dynamic component loading with markRaw for performance
    - Implement save functionality with getFormattedData pattern
    - Add navigation and user experience features (back button, help button)
    - Handle both create and update workflows
    - _Requirements: 1.1, 1.2, 1.5, 9.1, 9.5, 17.1, 17.2, 17.3, 17.4_

  - [ ]* 7.2 Write property test for question type builder mapping
    - **Property 1: Question Type Builder Mapping**
    - **Validates: Requirements 1.2, 2.2, 9.1**

  - [ ]* 7.3 Write property test for component registry mapping
    - **Property 23: Component Registry Mapping**
    - **Validates: Requirements 14.3**

- [ ] 8. Create question type builder components
  - [ ] 8.1 Implement base builder interface and common functionality
    - Create base builder mixin or composable with getFormattedData interface
    - Implement RichTextEditor integration with media toolbar actions
    - Add MediaFile modal integration for images, audio, and video
    - Set up consistent props interface for initial data
    - _Requirements: 9.2, 9.3, 9.4, 14.1, 14.2, 14.5_

  - [ ] 8.2 Implement MultipleChoiceQuestionBuilder component
    - Create options management with add/remove functionality
    - Implement media insertion for both question and options
    - Add correct answer selection interface
    - Handle option ordering and randomization settings
    - _Requirements: 2.2, 2.4, 16.1, 16.2, 16.3_

  - [ ] 8.3 Implement FillBlankQuestionBuilder component
    - Create blank insertion functionality with ___ markers
    - Implement answer management for multiple blanks
    - Add preview functionality showing blanks as input fields
    - Handle case sensitivity and alternative answer options
    - _Requirements: 2.2, 2.4, 16.1, 16.2_

  - [ ] 8.4 Implement TrueFalseQuestionBuilder component
    - Create simple true/false selection interface
    - Add explanation field for answer justification
    - Implement media insertion for question content
    - _Requirements: 2.2, 2.4, 16.1, 16.2_

  - [ ]* 8.5 Write property test for builder component interface consistency
    - **Property 21: Builder Component Interface Consistency**
    - **Validates: Requirements 9.3, 14.1**

  - [ ]* 8.6 Write property test for builder component props
    - **Property 22: Builder Component Props**
    - **Validates: Requirements 9.2, 14.2**

- [ ] 9. Implement remaining question type builders
  - [ ] 9.1 Create MatchingQuestionBuilder for pair matching questions
    - Implement left and right item management
    - Add drag-and-drop interface for creating matches
    - Handle media insertion for matching items
    - _Requirements: 2.2, 2.4, 16.1, 16.2, 16.3_

  - [ ] 9.2 Create MatchGroupQuestionBuilder for word categorization
    - Implement category and word management
    - Add drag-and-drop interface for grouping
    - Handle multiple categories with color coding
    - _Requirements: 2.2, 2.4, 16.1, 16.2_

  - [ ] 9.3 Create UnscrambleWordQuestionBuilder for letter arrangement
    - Implement word input with automatic letter scrambling
    - Add difficulty settings for scrambling algorithm
    - Provide preview of scrambled letters
    - _Requirements: 2.2, 2.4, 16.1, 16.2_

  - [ ] 9.4 Create remaining 11 question type builders (SelectNumber, SortNumbers, Comparison, FillSequence, DragDrop, ImageSelection, ClockInteractive, Ordering, Calculation, WordProblem, InteractiveColoring)
    - Implement each builder with type-specific interface
    - Ensure consistent media integration across all builders
    - Follow established patterns for data formatting and validation
    - _Requirements: 2.2, 2.4, 16.1, 16.2, 16.3_

- [ ]* 9.5 Write property test for media modal consistency
  - **Property 34: Media Modal Consistency**
  - **Validates: Requirements 16.1**

- [ ]* 9.6 Write property test for media selection integration
  - **Property 35: Media Selection Integration**
  - **Validates: Requirements 16.2, 16.4**

- [ ] 10. Implement media integration and content handling
  - [ ] 10.1 Create MediaFile component for media selection and upload
    - Implement file upload with type validation (image, audio, video)
    - Add media preview and selection interface
    - Handle media storage and URL generation
    - Integrate with Laravel storage system
    - _Requirements: 3.1, 3.2, 3.4_

  - [ ] 10.2 Implement content type handling and feature image logic
    - Add content_type assignment based on media insertion
    - Implement feature_image computed attribute in Question model
    - Handle media rendering in question display components
    - _Requirements: 3.2, 3.3, 3.5, 12.2, 12.3_

  - [ ]* 10.3 Write property test for media content type assignment
    - **Property 19: Media Content Type Assignment**
    - **Validates: Requirements 3.2**

  - [ ]* 10.4 Write property test for feature image attribute logic
    - **Property 32: Feature Image Attribute Logic**
    - **Validates: Requirements 12.3**

- [ ] 11. Checkpoint - Ensure question builders and media work
  - Ensure all tests pass, ask the user if questions arise.

- [ ] 12. Implement question options and relationships
  - [ ] 12.1 Create QuestionOption model with proper relationships and validation
    - Implement option_data JSON casting
    - Add order_index handling for option ordering
    - Set up cascade deletion with parent questions
    - Add validation for option data integrity
    - _Requirements: 11.1, 11.2, 11.4, 11.5_

  - [ ]* 12.2 Write property test for question options ordering
    - **Property 27: Question Options Ordering**
    - **Validates: Requirements 11.1**

  - [ ]* 12.3 Write property test for options data model support
    - **Property 28: Options Data Model Support**
    - **Validates: Requirements 11.2**

  - [ ]* 12.4 Write property test for cascade deletion integrity
    - **Property 29: Cascade Deletion Integrity**
    - **Validates: Requirements 11.4**

- [ ] 13. Implement advanced features and API responses
  - [ ] 13.1 Add comprehensive API response formatting
    - Implement proper JSON response format for AJAX requests
    - Add computed attributes to API responses (feature_image, etc.)
    - Handle both form submission and AJAX response patterns
    - Add success/error message handling
    - _Requirements: 10.1, 10.2, 10.3, 10.4, 10.5, 15.1, 15.4, 15.5_

  - [ ] 13.2 Implement subject relationship loading and display
    - Add eager loading for subject relationships to prevent N+1 queries
    - Implement subject display in question lists
    - Handle null subject cases gracefully
    - _Requirements: 7.2, 7.3, 15.3_

  - [ ]* 13.3 Write property test for API response completeness
    - **Property 24: API Response Completeness**
    - **Validates: Requirements 15.1, 15.4, 15.5**

  - [ ]* 13.4 Write property test for subject relationship loading
    - **Property 16: Subject Relationship Loading**
    - **Validates: Requirements 7.2, 7.3**

- [ ] 14. Implement validation and error handling
  - [ ] 14.1 Add comprehensive validation rules and error handling
    - Implement grade level validation (grade_1 through grade_12)
    - Add difficulty level validation (easy, medium, hard) with defaults
    - Implement JSON structure validation for question_data fields
    - Add referential integrity validation for subject_id
    - Handle validation errors with proper user feedback
    - _Requirements: 7.4, 7.5, 13.2, 13.3, 13.4, 13.5_

  - [ ]* 14.2 Write property test for grade level validation
    - **Property 17: Grade Level Validation**
    - **Validates: Requirements 7.4, 13.4**

  - [ ]* 14.3 Write property test for difficulty level validation
    - **Property 18: Difficulty Level Validation**
    - **Validates: Requirements 7.5, 13.5**

  - [ ]* 14.4 Write property test for JSON structure validation
    - **Property 25: JSON Structure Validation**
    - **Validates: Requirements 13.2**

  - [ ]* 14.5 Write property test for referential integrity validation
    - **Property 26: Referential Integrity Validation**
    - **Validates: Requirements 13.3**

- [ ] 15. Implement advanced UI features and user experience
  - [ ] 15.1 Add question display content completeness
    - Ensure question lists show all required information (ID, preview, subject, type, date)
    - Implement responsive design for different screen sizes
    - Add proper formatting for dates and content previews
    - Handle long content with truncation and ellipsis
    - _Requirements: 8.3, 17.5_

  - [ ] 15.2 Implement rich text editor integration
    - Add toolbar actions for media insertion in rich text editors
    - Integrate media selection system with text editor
    - Handle content formatting preservation
    - Add support for embedded media references
    - _Requirements: 12.5, 16.5_

  - [ ]* 15.3 Write property test for question display content completeness
    - **Property 20: Question Display Content Completeness**
    - **Validates: Requirements 8.3**

  - [ ]* 15.4 Write property test for content formatting preservation
    - **Property 33: Content Formatting Preservation**
    - **Validates: Requirements 12.5**

  - [ ]* 15.5 Write property test for rich text editor integration
    - **Property 37: Rich Text Editor Integration**
    - **Validates: Requirements 16.5**

- [ ] 16. Implement remaining property tests and edge cases
  - [ ]* 16.1 Write property test for admin access privilege
    - **Property 9: Admin Access Privilege**
    - **Validates: Requirements 5.4**

  - [ ]* 16.2 Write property test for unauthorized access rejection
    - **Property 10: Unauthorized Access Rejection**
    - **Validates: Requirements 5.5**

  - [ ]* 16.3 Write property test for default question ordering
    - **Property 13: Default Question Ordering**
    - **Validates: Requirements 6.4**

  - [ ]* 16.4 Write property test for question data schema validation
    - **Property 6: Question Data Schema Validation**
    - **Validates: Requirements 2.3**

  - [ ]* 16.5 Write property test for options referential integrity
    - **Property 30: Options Referential Integrity**
    - **Validates: Requirements 11.5**

  - [ ]* 16.6 Write property test for option-level media support
    - **Property 36: Option-Level Media Support**
    - **Validates: Requirements 16.3**

  - [ ]* 16.7 Write property test for builder media toolbar consistency
    - **Property 38: Builder Media Toolbar Consistency**
    - **Validates: Requirements 9.4, 14.5**

  - [ ]* 16.8 Write property test for component re-rendering on type change
    - **Property 39: Component Re-rendering on Type Change**
    - **Validates: Requirements 9.5**

  - [ ]* 16.9 Write property test for AJAX response format
    - **Property 40: AJAX Response Format**
    - **Validates: Requirements 10.2, 10.3**

- [ ] 17. Create comprehensive unit tests for specific scenarios
  - [ ]* 17.1 Write unit tests for UI-specific behaviors
    - Test empty state display when no questions exist
    - Test pagination display with exactly 15 questions per page
    - Test image thumbnail display for image content_type questions
    - Test navigation button functionality and routing
    - Test form submission workflows and redirects
    - _Requirements: 1.1, 1.5, 3.1, 3.3, 3.5, 6.3, 6.5, 8.1, 8.2, 8.4, 8.5, 10.1, 10.4, 10.5, 17.1, 17.2, 17.3, 17.4_

  - [ ]* 17.2 Write integration tests for complete workflows
    - Test complete question creation workflow from start to finish
    - Test question editing workflow with different question types
    - Test search and filtering with various combinations
    - Test media upload and insertion workflows
    - Test authorization scenarios with different user roles
    - _Requirements: Multiple workflow requirements_

- [ ] 18. Final integration and testing
  - [ ] 18.1 Integrate all components and ensure proper routing
    - Set up all routes in web.php with proper middleware
    - Ensure Inertia.js responses work correctly across all endpoints
    - Test complete user workflows from question list to creation to editing
    - Verify all 17 question types work end-to-end
    - _Requirements: All requirements integration_

  - [ ] 18.2 Performance optimization and final validation
    - Implement eager loading to prevent N+1 queries
    - Optimize Vue component loading and rendering
    - Add proper indexing for database queries
    - Validate all property tests pass with 100+ iterations
    - _Requirements: Performance and optimization_

- [ ] 19. Final checkpoint - Complete system validation
  - Ensure all tests pass, ask the user if questions arise.

## Notes

- Tasks marked with `*` are optional and can be skipped for faster MVP
- Each task references specific requirements for traceability
- Checkpoints ensure incremental validation at key milestones
- Property tests validate universal correctness properties with 100+ iterations each
- Unit tests validate specific examples, edge cases, and UI behaviors
- The implementation follows Laravel and Vue 3 best practices throughout