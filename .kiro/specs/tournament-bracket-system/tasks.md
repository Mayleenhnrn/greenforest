# Implementation Plan

- [x] 1. Set up database schema and models




  - [x] 1.1 Create migration for brackets table


    - Create migration file with id, competition_id, total_participants, total_rounds, is_published, settings, timestamps
    - Add foreign key constraint to competitions table
    - Add indexes for competition_id and is_published
    - _Requirements: 1.1, 1.2_
  
  - [x] 1.2 Create migration for matches table


    - Create migration file with all match fields (bracket_id, round_number, match_number, position, participant fields, winner fields, scores, is_bye, next_match_id, status, played_at, timestamps)
    - Add foreign key constraints to brackets and self-referencing next_match_id
    - Add indexes for bracket_id, round_number, and status
    - _Requirements: 1.1, 5.1, 5.2_
  
  - [x] 1.3 Create migration for bracket_seeds table


    - Create migration file with bracket_id, participant_id, participant_type, participant_name, seed_position, timestamps
    - Add foreign key constraint to brackets table
    - Add unique constraint on bracket_id and seed_position
    - _Requirements: 3.1, 3.2_
  
  - [x] 1.4 Create Bracket model


    - Define fillable fields and casts
    - Add relationships: competition(), matches(), seeds()
    - Implement getPublicUrl() method
    - Implement calculateTotalRounds() method
    - Implement isComplete() method
    - _Requirements: 1.1, 1.5, 7.2_
  
  - [x] 1.5 Create Match model


    - Define fillable fields and casts
    - Add relationships: bracket(), nextMatch()
    - Implement setWinner() method
    - Implement getParticipant1DisplayName() and getParticipant2DisplayName() methods
    - Add status enum accessor
    - _Requirements: 5.1, 5.2, 5.3_
  
  - [x] 1.6 Create BracketSeed model


    - Define fillable fields
    - Add relationship: bracket()
    - Add ordering scope by seed_position
    - _Requirements: 3.1, 3.2_

- [x] 2. Implement core bracket services





  - [x] 2.1 Create BracketService

    - Implement createBracket() method to initialize bracket from competition
    - Implement generateMatches() method to create match tree structure
    - Implement getBracketStructure() method to return organized bracket data
    - Implement calculateNextMatchPosition() helper method
    - _Requirements: 1.1, 1.2, 1.5_
  
  - [x] 2.2 Implement bye handling in BracketService


    - Create ByeHandler class with calculateByes() method
    - Implement distributeByes() method to assign byes to top seeds
    - Implement assignByeToMatch() method to mark match as bye and auto-advance
    - Implement getNextPowerOfTwo() helper method
    - _Requirements: 2.1, 2.2, 2.3, 2.4, 2.5_
  
  - [x] 2.3 Create SeedingService


    - Implement getDefaultSeeding() method to retrieve participants from competition
    - Implement applyStandardSeeding() method with tournament seeding algorithm
    - Implement updateSeeding() method to reorder seeds
    - Implement getStandardSeedPairings() helper for bracket pairings
    - _Requirements: 3.1, 3.2, 3.4, 3.5_
  
  - [x] 2.4 Implement winner advancement in BracketService


    - Implement advanceWinner() method to move winner to next match
    - Add validation to ensure winner is valid participant
    - Update next match with winner information
    - Handle final match completion
    - _Requirements: 5.1, 5.3, 5.4_
  
  - [x] 2.5 Implement bracket reset functionality


    - Implement resetBracket() method to clear all match results
    - Preserve bracket structure and seeds
    - Reset match statuses to pending
    - Clear winner assignments
    - _Requirements: 8.1, 8.2, 8.3_

- [x] 3. Create bracket management controllers










-

  - [x] 3.1 Create BracketController with CRUD operations







    - Implement create() method to show bracket creation form
    - Implement store() method to create new bracket
    - Implement show() method to display bracket with matches
    - Implement destroy() method to delete bracket
    - Add authorization checks for client ownership
    - _Requirements: 1.1, 1.2_
  
  - [x] 3.2 Implement bracket publishing in BracketController




    - Implement togglePublish() method to publish/unpublish bracket
    - Add validation to ensure bracket has matches before publishing
    - Update is_published flag
    - _Requirements: 7.1, 7.2_
  
  - [x] 3.3 Implement seeding interface in BracketController




    - Implement seeding() method to show seeding UI
    - Implement updateSeeding() method to save new seed order
    - Call SeedingService to regenerate bracket with new seeding
    - _Requirements: 3.1, 3.2, 3.3, 3.4_
  
  - [x] 3.4 Create MatchController for match operations




    - Implement updateResult() method to record match winner and scores
    - Add validation for winner selection
    - Call BracketService to advance winner
    - Return JSON response for AJAX updates
    - _Requirements: 5.1, 5.2, 5.3, 5.4_
  
  - [x] 3.5 Implement bracket editing in MatchController




    - Implement swapParticipants() method to swap participants between matches
    - Add validation to prevent invalid swaps
    - Update match records with new participants
    - _Requirements: 4.1, 4.2, 4.3, 4.4_

- [x] 4. Build bracket visualization views




  - [x] 4.1 Create bracket show view


    - Create resources/views/client/brackets/show.blade.php
    - Display bracket header with competition info and publish button
    - Include bracket tree component
    - Add buttons for seeding, reset, and export
    - _Requirements: 6.1, 6.2, 6.3_
  
  - [x] 4.2 Create bracket tree component


    - Create resources/views/components/bracket-tree.blade.php
    - Implement horizontal tree layout with CSS Grid
    - Display rounds as columns
    - Add visual connectors between matches
    - _Requirements: 6.1, 6.2, 6.3_
  
  - [x] 4.3 Create match component


    - Create resources/views/components/bracket-match.blade.php
    - Display participant names with seed numbers
    - Show match status with color coding
    - Add click handler to open result modal
    - Display bye indicator for bye matches
    - _Requirements: 2.4, 5.1, 6.4_
  
  - [x] 4.4 Create match result modal

    - Add modal HTML in bracket show view
    - Create form with winner selection radio buttons
    - Add optional score input fields
    - Implement AJAX submission to MatchController
    - Update bracket view on successful submission
    - _Requirements: 5.1, 5.2, 5.3, 5.4_
  
  - [x] 4.5 Implement bracket creation view


    - Create resources/views/client/brackets/create.blade.php
    - Display competition info and participant count
    - Show form to confirm bracket creation
    - Add option to proceed to seeding or use default seeding
    - _Requirements: 1.1, 1.2, 1.4_

- [x] 5. Implement seeding interface





  - [x] 5.1 Create seeding view


    - Create resources/views/client/brackets/seeding.blade.php
    - Display draggable list of participants with seed numbers
    - Show bracket preview on the side
    - Add save and cancel buttons
    - _Requirements: 3.1, 3.2, 3.3_
  
  - [x] 5.2 Implement drag-and-drop functionality


    - Add Sortable.js library for drag-and-drop
    - Initialize sortable list on participant container
    - Update seed numbers on drag
    - Send new order to server on save
    - _Requirements: 3.2, 3.3_
  
  - [x] 5.3 Add bracket preview in seeding view


    - Display simplified bracket structure
    - Show how participants will be matched based on seeding
    - Update preview when seeds are reordered
    - _Requirements: 3.4, 3.5_

- [x] 6. Create public bracket view





  - [x] 6.1 Create PublicBracketController


    - Implement show() method to display public bracket
    - Load bracket with matches and participants
    - Check if bracket is published
    - Return 404 if not published
    - _Requirements: 7.2, 7.3_
  
  - [x] 6.2 Create public bracket view


    - Create resources/views/public/bracket.blade.php
    - Display event and competition information
    - Include read-only bracket tree component
    - Add auto-refresh meta tag for live updates
    - Style for public viewing (no edit controls)
    - _Requirements: 7.3, 7.4, 7.5_
  
  - [x] 6.3 Add public bracket route


    - Add route: GET /bracket/{eventSlug}/{competitionId}/{bracketId}
    - Map to PublicBracketController@show
    - No authentication required
    - _Requirements: 7.2_
  
  - [x] 6.4 Implement mobile responsive design


    - Add CSS media queries for mobile screens
    - Enable horizontal scrolling for bracket on mobile
    - Adjust match card sizes for mobile
    - Test on various screen sizes
    - _Requirements: 9.1, 9.2, 9.3, 9.4_

- [x] 7. Add bracket management to competition page





  - [x] 7.1 Add bracket section to competition show view


    - Add "Tournament Bracket" section in resources/views/client/competitions/show.blade.php
    - Display "Create Bracket" button if no bracket exists
    - Display bracket summary and "View Bracket" button if bracket exists
    - Show bracket status (draft/published)
    - _Requirements: 1.1_
  

  - [x] 7.2 Add bracket routes

    - Add resource routes for brackets under competitions
    - Add route for seeding interface
    - Add route for match result updates
    - Add route for toggle publish
    - Group routes under client middleware
    - _Requirements: 1.1, 3.1, 5.1, 7.1_

- [x] 8. Implement bracket regeneration




  - [x] 8.1 Add regenerate functionality to BracketService


    - Implement regenerateBracket() method
    - Delete existing matches
    - Regenerate matches with new seeding
    - Preserve bracket settings
    - _Requirements: 3.4, 8.4_
  
  - [x] 8.2 Add regenerate button to bracket view


    - Add "Regenerate Bracket" button in bracket show view
    - Show confirmation dialog before regenerating
    - Call regenerateBracket() method
    - Redirect back to bracket view
    - _Requirements: 8.1, 8.4, 8.5_

- [x] 9. Add bracket reset functionality






  - [x] 9.1 Implement reset in BracketController

    - Add reset() method to BracketController
    - Call BracketService resetBracket() method
    - Add confirmation dialog in view
    - Redirect back to bracket view with success message
    - _Requirements: 8.1, 8.2, 8.3, 8.5_

- [x] 10. Implement round labeling




  - [x] 10.1 Add round name generation


    - Create helper method to generate round names (Round of 16, Quarter Final, Semi Final, Final)
    - Calculate round names based on total rounds and current round
    - Display round names in bracket view
    - _Requirements: 6.2_

- [x] 11. Add bracket completion detection




  - [x] 11.1 Implement completion check in Bracket model


    - Implement isComplete() method to check if all matches have winners
    - Display tournament winner prominently when complete
    - Add completion badge to bracket header
    - _Requirements: 6.5_

- [x] 12. Implement bracket export functionality



  - [x] 12.1 Create BracketExportService


    - Implement exportToPng() method using HTML to image conversion
    - Implement exportToPdf() method using PDF library
    - Implement generateBracketHtml() helper for export template
    - Add event name, competition name, and date to exports
    - _Requirements: 10.1, 10.2, 10.3, 10.4, 10.5_
  
  - [x] 12.2 Add export buttons to bracket view


    - Add "Export as PNG" button
    - Add "Export as PDF" button
    - Trigger download on button click
    - Show loading indicator during export
    - _Requirements: 10.1_

- [ ] 13. Add validation and error handling
  - [ ] 13.1 Implement bracket creation validation
    - Validate minimum 2 participants
    - Check competition has participants
    - Prevent duplicate bracket creation
    - Display error messages
    - _Requirements: 1.1, 1.2_
  
  - [ ] 13.2 Implement match result validation
    - Validate winner is one of the two participants
    - Prevent updating completed matches
    - Validate score format if provided
    - Display validation errors
    - _Requirements: 5.1, 5.2_
  
  - [ ] 13.3 Add bracket editing validation
    - Prevent editing completed matches
    - Validate participant swaps
    - Check bracket structure integrity
    - _Requirements: 4.4, 4.5_

- [ ] 14. Add styling and UI polish
  - [ ] 14.1 Style bracket tree layout
    - Add CSS for horizontal tree structure
    - Style match cards with borders and shadows
    - Add color coding for match statuses
    - Style visual connectors between matches
    - _Requirements: 6.1, 6.2, 6.3, 6.4_
  
  - [ ] 14.2 Add hover effects and animations
    - Add hover effects to match cards
    - Highlight match path on hover
    - Add transition animations for status changes
    - _Requirements: 6.4_
  
  - [ ] 14.3 Style seeding interface
    - Style draggable participant list
    - Add drag handle icons
    - Style seed number badges
    - Add visual feedback during drag
    - _Requirements: 3.1, 3.2, 3.3_

- [ ] 15. Integration and testing
  - [ ] 15.1 Test bracket creation flow
    - Test creating bracket with various participant counts
    - Test bye distribution for odd numbers
    - Test default seeding application
    - Verify bracket structure is correct
    - _Requirements: 1.1, 1.2, 2.1, 2.2, 2.3_
  
  - [ ] 15.2 Test match result flow
    - Test inputting match results
    - Test winner advancement to next round
    - Test completing entire tournament
    - Verify winner display
    - _Requirements: 5.1, 5.2, 5.3, 5.4, 5.5_
  
  - [ ] 15.3 Test seeding and regeneration
    - Test manual seeding with drag-and-drop
    - Test bracket regeneration with new seeding
    - Test reset functionality
    - _Requirements: 3.1, 3.2, 3.3, 3.4, 8.1, 8.2, 8.3_
  
  - [ ] 15.4 Test public bracket access
    - Test public URL generation
    - Test published bracket visibility
    - Test unpublished bracket returns 404
    - Test mobile responsive layout
    - _Requirements: 7.1, 7.2, 7.3, 7.4, 9.1, 9.2, 9.3_
