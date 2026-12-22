import api from './api';

export const catalogService = {
  getCatalog: (params = {}) => api.get('/catalog', { params }),
  getCatalogItem: (id) => api.get(`/catalog/${id}`),
};
