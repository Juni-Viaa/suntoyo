import { Outlet } from 'react-router-dom';
import Header from '../components/common/Header';

export default function Layout() {
  return (
    <div className="min-h-screen bg-gradient-to-br from-white to-gray-50 flex flex-col">
      <Header />
      <main className="flex-1 max-w-7xl w-full mx-auto">
        <Outlet />
      </main>
      <footer className="bg-[#E30613] text-white text-center py-4 mt-12">
        <p>&copy; 2026 Suntoyo Indonesia. All rights reserved.</p>
      </footer>
    </div>
  );
}
