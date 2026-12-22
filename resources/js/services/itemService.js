import api from './api';

export const itemService = {
  getItems: (params = {}) => api.get('/items', { params }),
  getItem: (id) => api.get(`/items/${id}`),
  createItem: (data) => api.post('/items', data, { headers: { 'Content-Type': 'multipart/form-data' } }),
  updateItem: (id, data) => api.put(`/items/${id}`, data, { headers: { 'Content-Type': 'multipart/form-data' } }),
  deleteItem: (id) => api.delete(`/items/${id}`),
  toggleStatus: (id) => api.patch(`/items/${id}/toggle`),
};
