import { useState, useEffect } from 'react';
import { useCategories } from '../../hooks/useCategories';
import Button from '../../components/ui/Button';
import Modal from '../../components/ui/Modal';
import TextInput from '../../components/form/TextInput';
import TextArea from '../../components/form/TextArea';
import LoadingSpinner from '../../components/common/LoadingSpinner';

export default function Categories() {
  const { categories, loading, fetchCategories, createCategory, updateCategory, deleteCategory } = useCategories();
  const [showForm, setShowForm] = useState(false);
  const [editingCategory, setEditingCategory] = useState(null);
  const [formData, setFormData] = useState({ name: '', description: '' });
  const [errors, setErrors] = useState({});
  const [toastMessage, setToastMessage] = useState('');

  useEffect(() => {
    fetchCategories();
  }, []);

  const handleInputChange = (e) => {
    const { name, value } = e.target;
    setFormData(prev => ({ ...prev, [name]: value }));
    if (errors[name]) {
      setErrors(prev => ({ ...prev, [name]: '' }));
    }
  };

  const validateForm = () => {
    const newErrors = {};
    if (!formData.name.trim()) newErrors.name = 'Nama kategori harus diisi';
    setErrors(newErrors);
    return Object.keys(newErrors).length === 0;
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    if (!validateForm()) return;

    try {
      if (editingCategory) {
        await updateCategory(editingCategory.id, formData);
        setToastMessage('Kategori berhasil diupdate');
      } else {
        await createCategory(formData);
        setToastMessage('Kategori berhasil dibuat');
      }
      setFormData({ name: '', description: '' });
      setEditingCategory(null);
      setShowForm(false);
      fetchCategories();
    } catch (err) {
      console.error(err);
    }
  };

  const handleEdit = (category) => {
    setEditingCategory(category);
    setFormData({ name: category.name, description: category.description || '' });
    setShowForm(true);
  };

  const handleDelete = async (id) => {
    if (window.confirm('Yakin ingin menghapus kategori ini?')) {
      try {
        await deleteCategory(id);
        setToastMessage('Kategori berhasil dihapus');
        fetchCategories();
      } catch (err) {
        console.error(err);
      }
    }
  };

  const handleCloseForm = () => {
    setShowForm(false);
    setEditingCategory(null);
    setFormData({ name: '', description: '' });
    setErrors({});
  };

  return (
    <div className="p-6">
      <div className="mb-6">
        <h1 className="text-3xl font-bold mb-2">Category Management</h1>
        <p className="text-gray-600">Total kategori: {categories.length}</p>
      </div>

      {toastMessage && (
        <div className="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
          {toastMessage}
        </div>
      )}

      <div className="mb-6">
        <Button onClick={() => setShowForm(true)}>+ Add Category</Button>
      </div>

      {loading ? (
        <LoadingSpinner />
      ) : (
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
          {categories.map(category => (
            <div key={category.id} className="glass-card p-4">
              <h3 className="font-bold text-lg mb-2">{category.name}</h3>
              <p className="text-gray-600 text-sm mb-4">{category.description}</p>
              <div className="flex gap-2">
                <Button variant="secondary" onClick={() => handleEdit(category)} className="flex-1">Edit</Button>
                <Button variant="danger" onClick={() => handleDelete(category.id)} className="flex-1">Delete</Button>
              </div>
            </div>
          ))}
        </div>
      )}

      <Modal isOpen={showForm} onClose={handleCloseForm} title={editingCategory ? 'Edit Category' : 'Add Category'}>
        <form onSubmit={handleSubmit} className="space-y-4">
          <TextInput
            label="Nama Kategori"
            name="name"
            value={formData.name}
            onChange={handleInputChange}
            placeholder="Contoh: Electronics"
            error={errors.name}
            required
          />
          <TextArea
            label="Deskripsi"
            name="description"
            value={formData.description}
            onChange={handleInputChange}
            placeholder="Deskripsi kategori (opsional)"
          />
          <div className="flex gap-2 justify-end pt-4">
            <Button variant="secondary" onClick={handleCloseForm} type="button">Batal</Button>
            <Button variant="primary" type="submit">
              {editingCategory ? 'Update' : 'Buat'}
            </Button>
          </div>
        </form>
      </Modal>
    </div>
  );
}
