import {StrictMode} from 'react';
import {createRoot} from 'react-dom/client';
import {BrowserRouter, Routes, Route} from 'react-router-dom';
import App from './App.tsx';
import {NewsListPage} from './pages/NewsListPage.tsx';
import {NewsDetailPage} from './pages/NewsDetailPage.tsx';
import {BioStorePage} from './pages/BioStorePage.tsx';
import './index.css';

createRoot(document.getElementById('root')!).render(
  <StrictMode>
    <BrowserRouter>
      <Routes>
        <Route path="/" element={<App />} />
        <Route path="/bio" element={<BioStorePage />} />
        <Route path="/link" element={<BioStorePage />} />
        <Route path="/store" element={<BioStorePage />} />
        <Route path="/berita" element={<NewsListPage />} />
        <Route path="/berita/:slug" element={<NewsDetailPage />} />
        <Route path="*" element={<App />} />
      </Routes>
    </BrowserRouter>
  </StrictMode>,
);
