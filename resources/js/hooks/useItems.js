import { useState, useCallback } from 'react';
import { itemService } from '../services/itemService';

export const useItems = () => {
  const [items, setItems] = useState([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);
  const [pagination, setPagination] = useState({});

  const fetchItems = useCallback(async (params = {}) => {
    setLoading(true);
    try {
      const response = await itemService.getItems(params);
      setItems(response.data.data);
      setPagination(response.data);
      setError(null);
    } catch (err) {
      setError(err.response?.data?.message || 'Failed to fetch items');
      setItems([]);
    } finally {
      setLoading(false);
    }
  }, []);

  const createItem = useCallback(async (data) => {
    try {
      const formData = new FormData();
      Object.keys(data).forEach(key => {
        if (data[key] !== null && data[key] !== undefined) {
          formData.append(key, data[key]);
        }
      });
      const response = await itemService.createItem(formData);
      setError(null);
      return response.data;
    } catch (err) {
      const errMsg = err.response?.data?.message || 'Failed to create item';
      setError(errMsg);
      throw err;
    }
  }, []);

  const updateItem = useCallback(async (id, data) => {
    try {
      const formData = new FormData();
      Object.keys(data).forEach(key => {
        if (data[key] !== null && data[key] !== undefined) {
          formData.append(key, data[key]);
        }
      });
      const response = await itemService.updateItem(id, formData);
      setError(null);
      return response.data;
    } catch (err) {
      const errMsg = err.response?.data?.message || 'Failed to update item';
      setError(errMsg);
      throw err;
    }
  }, []);

  const deleteItem = useCallback(async (id) => {
    try {
      await itemService.deleteItem(id);
      setError(null);
    } catch (err) {
      const errMsg = err.response?.data?.message || 'Failed to delete item';
      setError(errMsg);
      throw err;
    }
  }, []);

  const toggleStatus = useCallback(async (id) => {
    try {
      const response = await itemService.toggleStatus(id);
      setError(null);
      return response.data;
    } catch (err) {
      const errMsg = err.response?.data?.message || 'Failed to toggle status';
      setError(errMsg);
      throw err;
    }
  }, []);

  return { items, loading, error, pagination, fetchItems, createItem, updateItem, deleteItem, toggleStatus };
};
