import { useState, useEffect } from 'react';
import { useItems } from '../../hooks/useItems';
import { useCategories } from '../../hooks/useCategories';
import Button from '../../components/ui/Button';
import Modal from '../../components/ui/Modal';
import LoadingSpinner from '../../components/common/LoadingSpinner';
import ItemForm from './ItemForm';

export default function Dashboard() {
  const { items, loading, error, pagination, fetchItems, createItem, updateItem, deleteItem, toggleStatus } = useItems();
  const { categories, fetchCategories } = useCategories();
  const [showForm, setShowForm] = useState(false);
  const [editingItem, setEditingItem] = useState(null);
  const [search, setSearch] = useState('');
  const [categoryFilter, setCategoryFilter] = useState('');
  const [currentPage, setCurrentPage] = useState(1);
  const [perPage, setPerPage] = useState(10);
  const [confirmDelete, setConfirmDelete] = useState(null);
  const [toastMessage, setToastMessage] = useState('');

  useEffect(() => {
    fetchCategories();
    loadItems();
  }, []);

  const loadItems = (page = 1) => {
    fetchItems({
      page,
      per_page: perPage,
      search: search || undefined,
      category_id: categoryFilter || undefined,
    });
    setCurrentPage(page);
  };

  useEffect(() => {
    setCurrentPage(1);
  }, [search, categoryFilter, perPage]);

  useEffect(() => {
    if (currentPage === 1 && search !== '' && categoryFilter !== '') {
      loadItems(1);
    }
  }, [search, categoryFilter, perPage]);

  const handleCreateItem = async (data) => {
    try {
      await createItem(data);
      setToastMessage('Item berhasil dibuat');
      setShowForm(false);
      loadItems(1);
    } catch (err) {
      console.error(err);
    }
  };

  const handleUpdateItem = async (data) => {
    try {
      await updateItem(editingItem.id, data);
      setToastMessage('Item berhasil diupdate');
      setEditingItem(null);
      setShowForm(false);
      loadItems(currentPage);
    } catch (err) {
      console.error(err);
    }
  };

  const handleDeleteItem = async (id) => {
    try {
      await deleteItem(id);
      setToastMessage('Item berhasil dihapus');
      setConfirmDelete(null);
      loadItems(currentPage);
    } catch (err) {
      console.error(err);
    }
  };

  const handleToggleStatus = async (item) => {
    try {
      await toggleStatus(item.id);
      setToastMessage(`Item ${item.is_active ? 'dinonaktifkan' : 'diaktifkan'}`);
      loadItems(currentPage);
    } catch (err) {
      console.error(err);
    }
  };

  const handleCloseForm = () => {
    setShowForm(false);
    setEditingItem(null);
  };

  return (
    <div className="p-6">
      <div className="mb-6">
        <h1 className="text-3xl font-bold mb-2">Item Management</h1>
        <p className="text-gray-600">Total items: {pagination.total || 0}</p>
      </div>

      {toastMessage && (
        <div className="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
          {toastMessage}
        </div>
      )}

      {error && (
        <div className="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
          {error}
        </div>
      )}

      <div className="glass-effect p-4 mb-6 rounded-lg">
        <div className="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
          <input
            type="text"
            placeholder="Cari item..."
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
          <select
            value={perPage}
            onChange={(e) => setPerPage(Number(e.target.value))}
            className="px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#E30613]"
          >
            <option value="10">10 per page</option>
            <option value="25">25 per page</option>
            <option value="50">50 per page</option>
          </select>
          <Button onClick={() => setShowForm(true)}>+ Create Item</Button>
        </div>
      </div>

      {loading ? (
        <LoadingSpinner />
      ) : (
        <div className="overflow-x-auto">
          <table className="w-full border-collapse">
            <thead>
              <tr className="bg-[#E30613] text-white">
                <th className="px-4 py-2 text-left">Nama</th>
                <th className="px-4 py-2 text-left">Brand</th>
                <th className="px-4 py-2 text-left">Tipe</th>
                <th className="px-4 py-2 text-left">Kategori</th>
                <th className="px-4 py-2 text-left">Gambar</th>
                <th className="px-4 py-2 text-left">Status</th>
                <th className="px-4 py-2 text-left">Aksi</th>
              </tr>
            </thead>
            <tbody>
              {items.length === 0 ? (
                <tr>
                  <td colSpan="7" className="text-center py-4 text-gray-500">Tidak ada item</td>
                </tr>
              ) : (
                items.map(item => (
                  <tr key={item.id} className="border-b hover:bg-gray-50">
                    <td className="px-4 py-2">{item.name}</td>
                    <td className="px-4 py-2">{item.brand}</td>
                    <td className="px-4 py-2">{item.type}</td>
                    <td className="px-4 py-2">{item.category?.name}</td>
                    <td className="px-4 py-2">
                      {item.image_url && (
                        <img src={item.image_url} alt={item.name} className="h-10 w-10 object-cover rounded" />
                      )}
                    </td>
                    <td className="px-4 py-2">
                      <button
                        onClick={() => handleToggleStatus(item)}
                        className={`px-3 py-1 rounded text-white text-sm font-medium ${item.is_active ? 'bg-green-500' : 'bg-gray-500'}`}
                      >
                        {item.is_active ? 'Active' : 'Inactive'}
                      </button>
                    </td>
                    <td className="px-4 py-2 space-x-2">
                      <button
                        onClick={() => { setEditingItem(item); setShowForm(true); }}
                        className="px-3 py-1 bg-blue-500 text-white rounded text-sm hover:bg-blue-600"
                      >
                        Edit
                      </button>
                      <button
                        onClick={() => setConfirmDelete(item)}
                        className="px-3 py-1 bg-red-500 text-white rounded text-sm hover:bg-red-600"
                      >
                        Delete
                      </button>
                    </td>
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>
      )}

      {pagination.last_page > 1 && (
        <div className="mt-4 flex justify-center gap-2">
          {Array.from({ length: pagination.last_page }, (_, i) => i + 1).map(page => (
            <button
              key={page}
              onClick={() => loadItems(page)}
              className={`px-3 py-1 rounded ${currentPage === page ? 'bg-[#E30613] text-white' : 'bg-gray-200'}`}
            >
              {page}
            </button>
          ))}
        </div>
      )}

      <Modal isOpen={showForm} onClose={handleCloseForm} title={editingItem ? 'Edit Item' : 'Create Item'}>
        <ItemForm
          item={editingItem}
          categories={categories}
          onSubmit={editingItem ? handleUpdateItem : handleCreateItem}
          onCancel={handleCloseForm}
          loading={loading}
        />
      </Modal>

      <Modal isOpen={!!confirmDelete} onClose={() => setConfirmDelete(null)} title="Confirm Delete">
        <div className="space-y-4">
          <p>Apakah Anda yakin ingin menghapus item <strong>{confirmDelete?.name}</strong>?</p>
          <div className="flex gap-2 justify-end">
            <Button variant="secondary" onClick={() => setConfirmDelete(null)}>Batal</Button>
            <Button variant="danger" onClick={() => handleDeleteItem(confirmDelete.id)}>Hapus</Button>
          </div>
        </div>
      </Modal>
    </div>
  );
}
