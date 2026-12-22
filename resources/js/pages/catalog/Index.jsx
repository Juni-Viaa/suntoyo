import { useState, useEffect } from 'react';
import { catalogService } from '../../services/catalogService';
import { useCategories } from '../../hooks/useCategories';
import Button from '../../components/ui/Button';
import LoadingSpinner from '../../components/common/LoadingSpinner';
import Modal from '../../components/ui/Modal';

export default function CatalogIndex() {
  const { categories, fetchCategories } = useCategories();
  const [items, setItems] = useState([]);
  const [loading, setLoading] = useState(false);
  const [search, setSearch] = useState('');
  const [categoryFilter, setCategoryFilter] = useState('');
  const [currentPage, setCurrentPage] = useState(1);
  const [pagination, setPagination] = useState({});
  const [selectedItem, setSelectedItem] = useState(null);
  const [showDetail, setShowDetail] = useState(false);

  useEffect(() => {
    fetchCategories();
    loadCatalog();
  }, []);

  const loadCatalog = (page = 1) => {
    setLoading(true);
    catalogService.getCatalog({
      page,
      per_page: 12,
      search: search || undefined,
      category_id: categoryFilter || undefined,
    })
      .then(res => {
        setItems(res.data.data);
        setPagination(res.data);
        setCurrentPage(page);
      })
      .catch(err => console.error(err))
      .finally(() => setLoading(false));
  };

  useEffect(() => {
    setCurrentPage(1);
  }, [search, categoryFilter]);

  useEffect(() => {
    if (currentPage === 1) {
      loadCatalog(1);
    }
  }, [search, categoryFilter]);

  const handleClearFilter = () => {
    setSearch('');
    setCategoryFilter('');
    setCurrentPage(1);
    loadCatalog(1);
  };

  const handleViewDetail = (item) => {
    setSelectedItem(item);
    setShowDetail(true);
  };

  return (
    <div className="p-6">
      <div className="mb-6">
        <h1 className="text-4xl font-bold mb-2 text-[#E30613]">Product Catalog</h1>
        <p className="text-gray-600">Jelajahi katalog produk kami</p>
      </div>

      <div className="glass-effect p-4 mb-6 rounded-lg">
        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
          <input
            type="text"
            placeholder="Cari produk..."
            value={search}
            onChange={(e) => setSearch(e.target.value)}
            className="px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#E30613]"
          />
          <select
            value={categoryFilter}
            onChange={(e) => setCategoryFilter(e.target.value)}
            className="px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#E30613]"
          >
            <option value="">Semua Kategori</option>
            {categories.map(cat => (
              <option key={cat.id} value={cat.id}>{cat.name}</option>
            ))}
          </select>
          <Button onClick={handleClearFilter}>Clear Filter</Button>
        </div>
      </div>

      {loading ? (
        <LoadingSpinner />
      ) : (
        <>
          {items.length === 0 ? (
            <div className="text-center py-12">
              <p className="text-gray-500 mb-4">Tidak ada produk ditemukan</p>
              <Button onClick={handleClearFilter}>Reset Filter</Button>
            </div>
          ) : (
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
              {items.map(item => (
                <div key={item.id} className="glass-card p-4 hover:shadow-lg transition cursor-pointer" onClick={() => handleViewDetail(item)}>
                  {item.image_url && (
                    <div className="mb-4 h-48 overflow-hidden rounded-md bg-gray-100">
                      <img src={item.image_url} alt={item.name} className="w-full h-full object-cover" />
                    </div>
                  )}
                  <h3 className="font-bold text-lg mb-1">{item.name}</h3>
                  <p className="text-sm text-gray-600 mb-2">{item.brand} - {item.type}</p>
                  <p className="text-sm text-gray-500 mb-3 line-clamp-2">{item.description}</p>
                  <div className="flex justify-between items-center">
                    <span className="text-xs bg-[#E30613] text-white px-2 py-1 rounded">{item.category?.name}</span>
                    <Button onClick={(e) => { e.stopPropagation(); handleViewDetail(item); }}>View</Button>
                  </div>
                </div>
              ))}
            </div>
          )}

          {pagination.last_page > 1 && (
            <div className="flex justify-center gap-2">
              {Array.from({ length: pagination.last_page }, (_, i) => i + 1).map(page => (
                <button
                  key={page}
                  onClick={() => loadCatalog(page)}
                  className={`px-3 py-1 rounded ${currentPage === page ? 'bg-[#E30613] text-white' : 'bg-gray-200'}`}
                >
                  {page}
                </button>
              ))}
            </div>
          )}
        </>
      )}

      <Modal isOpen={showDetail} onClose={() => setShowDetail(false)} title="" size="lg">
        {selectedItem && (
          <div className="space-y-4">
            {selectedItem.image_url && (
              <img src={selectedItem.image_url} alt={selectedItem.name} className="w-full h-96 object-cover rounded" />
            )}
            <div>
              <h2 className="text-2xl font-bold mb-2">{selectedItem.name}</h2>
              <p className="text-lg text-[#E30613] font-semibold mb-4">{selectedItem.brand} - {selectedItem.type}</p>
              <p className="text-gray-700 mb-4">{selectedItem.description}</p>
              <div className="bg-gray-100 p-3 rounded">
                <p className="font-semibold mb-2">Kategori: {selectedItem.category?.name}</p>
                {selectedItem.specification && Object.keys(selectedItem.specification).length > 0 && (
                  <div>
                    <p className="font-semibold mb-2">Spesifikasi:</p>
                    <ul className="list-disc list-inside">
                      {Object.entries(selectedItem.specification).map(([key, value]) => (
                        <li key={key}>{key}: {String(value)}</li>
                      ))}
                    </ul>
                  </div>
                )}
              </div>
            </div>
          </div>
        )}
      </Modal>
    </div>
  );
}
