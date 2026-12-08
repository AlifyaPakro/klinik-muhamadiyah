status: active
pass: 1
goal: Setup React+Vite stack in existing Laravel app.
lanes:
  - setup: Initialize React dependencies (react, react-dom, @vitejs/plugin-react).
  - config: Configure vite.config.js for React.
  - bridge: Integrate basic App root component into app.blade.php.
References:
  - package.json
  - vite.config.js
  - resources/views/layouts/app.blade.php
known-issues:
  - Blade templates remain unmigrated.
  - React/Blade hybrid state not yet defined.
