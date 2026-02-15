import React from "react";
import ReactDOM from "react-dom/client";
import Dashboard from "./Pages/Dashboard"; // Pastikan Dashboard diexport dengan default

const root = document.getElementById("dashboard");

if (root) {
  ReactDOM.createRoot(root).render(<Dashboard />);
}
