import React from 'react';
import ReactDOM from 'react-dom/client';

const App = () => (
    <div className="p-10 text-center">
        <h1 className="text-3xl font-bold">Klinik React Powered</h1>
        <p>App running.</p>
    </div>
);

const root = document.getElementById('app');
if (root) {
    ReactDOM.createRoot(root).render(<App />);
}
