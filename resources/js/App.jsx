import { BrowserRouter, Routes, Route } from 'react-router-dom';
import Layout from './pages/Layout';
import Dashboard from './pages/admin/Dashboard';
import Categories from './pages/admin/Categories';
import CatalogIndex from './pages/catalog/Index';
import '../css/app.css';

export default function App() {
  return (
    <BrowserRouter>
      <Routes>
        <Route element={<Layout />}>
          <Route path="/" element={<CatalogIndex />} />
          <Route path="/catalog" element={<CatalogIndex />} />
          <Route path="/admin/dashboard" element={<Dashboard />} />
          <Route path="/admin/categories" element={<Categories />} />
        </Route>
      </Routes>
    </BrowserRouter>
  );
}
