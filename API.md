# Turismo67 backend API

All mutation routes use Laravel CSRF protection and must be sent as normal web/Inertia requests.

## Public

- `GET /` — public agenda with approved, future events
- Query parameters: `search`, `category`, `date`

## Authenticated events

- `POST /events` — create event (organizer/admin)
- `PUT /events/{event}` — update owned event or admin event
- `DELETE /events/{event}` — delete owned event or admin event
- Uploaded file field: `image` (JPEG/PNG/WebP, max 5 MB)

## Moderation

- `POST /events/{event}/approve` — curator/admin approves event
- `POST /events/{event}/reject` — curator/admin rejects event
- Reject body field: `reason`

## Administration

- `POST /admin/curators` — create curator
- `PATCH /admin/curators/{user}/toggle` — activate/deactivate curator
- `POST /admin/categories` — create category
- `PATCH /admin/categories/{category}/toggle` — activate/deactivate category
- `DELETE /admin/categories/{category}` — delete unused category
- `PATCH /admin/events/{event}/featured` — toggle featured status

## Dashboard

- `GET /dashboard/statistics` — role-aware event, user, category, and audit statistics

## Roles

- `organizer` — creates and maintains own events
- `curator` — approves/rejects events
- `admin` — manages curators, categories, featured events, and audits

## Event statuses

- `pending`
- `approved`
- `rejected`
