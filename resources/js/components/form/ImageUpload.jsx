import { useState } from 'react';

export default function ImageUpload({ name, onChange, preview, error }) {
  const [isDragging, setIsDragging] = useState(false);

  const handleDragOver = (e) => {
    e.preventDefault();
    setIsDragging(true);
  };

  const handleDragLeave = () => {
    setIsDragging(false);
  };

  const handleDrop = (e) => {
    e.preventDefault();
    setIsDragging(false);
    const files = e.dataTransfer.files;
    if (files.length > 0) {
      onChange({ target: { files } });
    }
  };

  return (
    <div className="mb-4">
      <label className="block text-sm font-medium mb-1">Gambar <span className="text-red-600">*</span></label>
      <div
        onDragOver={handleDragOver}
        onDragLeave={handleDragLeave}
        onDrop={handleDrop}
        className={`border-2 border-dashed rounded-md p-8 text-center cursor-pointer transition ${isDragging ? 'border-[#E30613] bg-red-50' : 'border-gray-300'}`}
      >
        <input
          type="file"
          name={name}
          onChange={onChange}
          accept="image/*"
          className="hidden"
          id={name}
        />
        <label htmlFor={name} className="cursor-pointer">
          {preview ? (
            <div className="space-y-2">
              <img src={preview} alt="Preview" className="max-h-48 mx-auto rounded" />
              <p className="text-sm text-gray-600">Klik atau drag untuk ganti gambar</p>
            </div>
          ) : (
            <div className="space-y-2">
              <p className="text-sm text-gray-600">📁 Drag & drop gambar di sini atau klik untuk pilih</p>
              <p className="text-xs text-gray-500">JPG atau PNG, max 2MB</p>
            </div>
          )}
        </label>
      </div>
      {error && <p className="text-red-500 text-sm mt-1">{error}</p>}
    </div>
  );
}
