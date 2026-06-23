# PRITECH Laravel Mini Issue Tracker

Mini Issue Tracker built for the PRITECH Laravel technical task.

The implementation follows Laravel 13 conventions, Blade views, Form Request validation, Eloquent relationships, factories/seeders, AJAX interactions, and a Repository + Service layer structure.

## Features

- Projects CRUD.
- Project detail page with related issues.
- Issues CRUD.
- Issue filters by status, priority, and tag.
- Tags list and create form.
- Attach/detach tags to an issue via AJAX.
- Issue detail page with tags and comments.
- Comments loaded via AJAX with pagination.
- Add comment via AJAX with inline validation errors.
- Demo data through factories and seeders.
- Separate migration that adds `start_date` and `deadline` to `projects`.

No bonus features or automated tests were added, because they are not required in the provided PDF.

## Tech Stack

- Laravel 13
- PHP 8.3+
- Blade
- Vanilla JavaScript / Fetch API
- SQLite for local setup
- Eloquent ORM
- Repository Pattern
- Service layer

## Architecture

The application flow is:

```text
Blade / JavaScript
  -> Controller
  -> Form Request
  -> Service
  -> Repository Interface
  -> Repository
  -> Eloquent Model
  -> Database
```

This keeps responsibilities clear:

- Controllers handle HTTP requests and responses.
- Form Requests handle validation.
- Services coordinate application use cases.
- Repositories contain database queries.
- Models define relationships, fillable fields, and casts.
- Blade renders the UI.
- JavaScript handles the required AJAX behavior.

## Main Structure

```text
app
  Http
    Controllers
      ProjectController.php
      IssueController.php
      IssueTagController.php
      IssueCommentController.php
      TagController.php
    Requests
      StoreProjectRequest.php
      UpdateProjectRequest.php
      StoreIssueRequest.php
      UpdateIssueRequest.php
      AttachIssueTagRequest.php
      StoreTagRequest.php
      StoreCommentRequest.php
  Interfaces
    BaseInterface.php
    ProjectInterface.php
    IssueInterface.php
    TagInterface.php
    CommentInterface.php
  Models
    Project.php
    Issue.php
    Tag.php
    Comment.php
  Repositories
    BaseRepository.php
    ProjectRepository.php
    IssueRepository.php
    TagRepository.php
    CommentRepository.php
  Services
    ProjectService.php
    IssueService.php
    TagService.php
    CommentService.php
```

The structure is intentionally flat where a folder would contain only one class. This keeps the codebase easier to navigate while still showing the Repository Pattern clearly.

## Database

Core tables:

- `projects`
- `issues`
- `tags`
- `comments`
- `issue_tag`

Relationships:

- Project has many Issues.
- Issue belongs to Project.
- Issue has many Comments.
- Comment belongs to Issue.
- Issue belongs to many Tags.
- Tag belongs to many Issues.

## Setup

Install dependencies:

```bash
composer install
```

Create environment file:

```bash
cp .env.example .env
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
```

Run migrations and seed demo data:

```bash
php artisan migrate:fresh --seed
```

Start the application:

```bash
php artisan serve
```

Open:

```text
http://127.0.0.1:8000/projects
```

## Manual Verification

Recommended checks:

```bash
php artisan route:list
php artisan migrate:fresh --seed
```

Manual browser QA:

- Create, edit, view, and delete a project.
- Open a project and verify its issues are listed.
- Create, edit, view, and delete an issue.
- Filter issues by status, priority, and tag.
- Create a tag.
- Attach a tag to an issue without page reload.
- Detach a tag from an issue without page reload.
- Open issue detail and verify comments load via AJAX.
- Add a comment and verify it appears at the top of the list.
- Submit invalid comment data and verify inline validation errors.

## Notes

- The UI is built with Blade and static CSS in `public/css/app.css`, so no npm build is required to view the app.
- The Laravel skeleton may include standard framework files such as default auth model/configuration, but no authentication or authorization feature was implemented for this task.
- The implementation avoids out-of-scope bonus features to stay aligned with the PDF requirements.
