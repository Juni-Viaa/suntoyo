import { useState, useEffect } from 'react';
import TextInput from '../../components/form/TextInput';
import TextArea from '../../components/form/TextArea';
import Select from '../../components/form/Select';
import ImageUpload from '../../components/form/ImageUpload';
import Button from '../../components/ui/Button';

export default function ItemForm({ item, categories, onSubmit, onCancel, loading }) {
  const [formData, setFormData] = useState({
    category_id: '',
    name: '',
    brand: '',
    type: '',
    description: '',
    specification: '',
  });
  const [image, setImage] = useState(null);
  const [preview, setPreview] = useState(null);
  const [errors, setErrors] = useState({});

  useEffect(() => {
    if (item) {
      setFormData({
        category_id: item.category_id,
        name: item.name,
        brand: item.brand,
        type: item.type,
        description: item.description || '',
        specification: JSON.stringify(item.specification || {}),
      });
      if (item.image_path) {
        setPreview(item.image_url);
      }
    }
  }, [item]);

  const handleInputChange = (e) => {
    const { name, value } = e.target;
    setFormData(prev => ({ ...prev, [name]: value }));
    if (errors[name]) {
      setErrors(prev => ({ ...prev, [name]: '' }));
    }
  };

  const handleImageChange = (e) => {
    const file = e.target.files?.[0];
    if (file) {
      setImage(file);
      const reader = new FileReader();
      reader.onloadend = () => setPreview(reader.result);
      reader.readAsDataURL(file);
      if (errors.image) {
        setErrors(prev => ({ ...prev, image: '' }));
      }
    }
  };

  const validateForm = () => {
    const newErrors = {};
    if (!formData.category_id) newErrors.category_id = 'Kategori harus dipilih';
    if (!formData.name.trim()) newErrors.name = 'Nama harus diisi';
    if (formData.name.length > 100) newErrors.name = 'Nama maksimal 100 karakter';
    if (!formData.brand.trim()) newErrors.brand = 'Brand harus diisi';
    if (formData.brand.length > 50) newErrors.brand = 'Brand maksimal 50 karakter';
    if (!formData.type.trim()) newErrors.type = 'Tipe harus diisi';
    if (formData.type.length > 50) newErrors.type = 'Tipe maksimal 50 karakter';
    if (formData.description.length > 500) newErrors.description = 'Deskripsi maksimal 500 karakter';
    if (!item && !image) newErrors.image = 'Gambar harus diupload';
    setErrors(newErrors);
    return Object.keys(newErrors).length === 0;
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    if (!validateForm()) return;

    const data = {
      category_id: formData.category_id,
      name: formData.name,
      brand: formData.brand,
      type: formData.type,
      description: formData.description,
      specification: formData.specification ? JSON.parse(formData.specification) : null,
    };

    if (image) {
      data.image = image;
    }

    try {
      await onSubmit(data);
    } catch (err) {
      console.error(err);
    }
  };

  return (
    <form onSubmit={handleSubmit} className="space-y-4">
      <Select
        label="Kategori"
        name="category_id"
        value={formData.category_id}
        onChange={handleInputChange}
        options={categories}
        error={errors.category_id}
        required
      />
      <TextInput
        label="Nama Item"
        name="name"
        value={formData.name}
        onChange={handleInputChange}
        placeholder="Contoh: Samsung QLED 55"
        error={errors.name}
        required
      />
      <TextInput
        label="Brand"
        name="brand"
        value={formData.brand}
        onChange={handleInputChange}
        placeholder="Contoh: Samsung"
        error={errors.brand}
        required
      />
      <TextInput
        label="Tipe/Model"
        name="type"
        value={formData.type}
        onChange={handleInputChange}
        placeholder="Contoh: QLED 55 inch"
        error={errors.type}
        required
      />
      <TextArea
        label="Deskripsi"
        name="description"
        value={formData.description}
        onChange={handleInputChange}
        placeholder="Deskripsi produk (opsional)"
        error={errors.description}
      />
      <div>
        <label className="block text-sm font-medium mb-1">Spesifikasi (JSON)</label>
        <textarea
          name="specification"
          value={formData.specification}
          onChange={handleInputChange}
          placeholder='{"cpu": "...", "ram": "..."}'
          rows="4"
          className="w-full px-4 py-2 border border-gray-300 rounded-md font-mono text-sm"
        />
      </div>
      <ImageUpload
        name="image"
        onChange={handleImageChange}
        preview={preview}
        error={errors.image}
      />
      <div className="flex gap-2 justify-end pt-4">
        <Button variant="secondary" onClick={onCancel} type="button">Batal</Button>
        <Button variant="primary" type="submit" disabled={loading}>
          {loading ? 'Menyimpan...' : item ? 'Update' : 'Buat Item'}
        </Button>
      </div>
    </form>
  );
}
