# Frontend (React) — Graduation Clearance System

Quick start:

1. Install dependencies

```bash
cd frontend
npm install
npm run dev
```

2. Open http://localhost:3000

Notes on backend integration
- `src/api/client.js` sets `API_BASE` default to `/gr/Graduation%20Clearance%20System/backend` so frontend will call PHP endpoints in your existing `backend/` folder. Adjust `VITE_API_BASE` in `.env` or edit `client.js` when serving frontend from a different host.
- The frontend expects the following server endpoints that return JSON:
  - `apply_clearance_api.php` (POST) — accepts JSON body with student data, returns `{ success: true }` on success.
  - `student_login_api.php` (POST) — accepts `{ email, password }`, returns `{ success:true, student:{...} }`.
  - `get_application_details_api.php?email=...` (GET) — returns `{ student, application, departments:[ {name,status,comment}, ... ] }
  - `applications_api.php` (GET) — admin list of applications as `{ applications: [...] }`.
  - `update_status_api.php` (POST) — accepts `{ application_id, status, comment }` and returns success JSON.

If your current PHP endpoints do not return JSON, create thin JSON wrapper scripts in `backend/` that call the existing functions and echo JSON responses. Keep same session/auth logic.
