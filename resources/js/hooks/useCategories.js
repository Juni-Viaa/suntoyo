import { useState, useCallback } from 'react';
import { categoryService } from '../services/categoryService';

export const useCategories = () => {
  const [categories, setCategories] = useState([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);

  const fetchCategories = useCallback(async () => {
    setLoading(true);
    try {
      const response = await categoryService.getCategories();
      setCategories(response.data);
      setError(null);
    } catch (err) {
      setError(err.response?.data?.message || 'Failed to fetch categories');
      setCategories([]);
    } finally {
      setLoading(false);
    }
  }, []);

  const createCategory = useCallback(async (data) => {
    try {
      const response = await categoryService.createCategory(data);
      setError(null);
      return response.data;
    } catch (err) {
      const errMsg = err.response?.data?.message || 'Failed to create category';
      setError(errMsg);
      throw err;
    }
  }, []);

  const updateCategory = useCallback(async (id, data) => {
    try {
      const response = await categoryService.updateCategory(id, data);
      setError(null);
      return response.data;
    } catch (err) {
      const errMsg = err.response?.data?.message || 'Failed to update category';
      setError(errMsg);
      throw err;
    }
  }, []);

  const deleteCategory = useCallback(async (id) => {
    try {
      await categoryService.deleteCategory(id);
      setError(null);
    } catch (err) {
      const errMsg = err.response?.data?.message || 'Failed to delete category';
      setError(errMsg);
      throw err;
    }
  }, []);

  return { categories, loading, error, fetchCategories, createCategory, updateCategory, deleteCategory };
};
