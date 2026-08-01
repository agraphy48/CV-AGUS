// Central API configuration.
// In development, Vite injects VITE_API_BASE from a local .env file if present.
// In production (Vercel), set VITE_API_BASE to the deployed Laravel backend URL.
// Falls back to local Laravel for local development.
export const API_BASE =
  (import.meta.env.VITE_API_BASE as string | undefined) ||
  'http://localhost:8000';

// Export the CV PDF download endpoint builder for consistency.
export const getCvDownloadUrl = (): string => `${API_BASE}/cv/download-dark`;
