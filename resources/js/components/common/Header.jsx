import { Link } from 'react-router-dom';

export default function Header() {
  return (
    <header className="bg-white shadow-md border-b-4 border-[#E30613]">
      <div className="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
        <Link to="/" className="flex items-center gap-2">
          <div className="bg-[#E30613] text-white px-3 py-2 rounded font-bold text-lg">SY</div>
          <span className="font-bold text-xl hidden sm:inline">Suntoyo POS</span>
        </Link>
        <nav className="flex gap-4">
          <Link to="/catalog" className="hover:text-[#E30613] transition">Catalog</Link>
          <Link to="/admin/dashboard" className="hover:text-[#E30613] transition">Admin</Link>
        </nav>
      </div>
    </header>
  );
}
