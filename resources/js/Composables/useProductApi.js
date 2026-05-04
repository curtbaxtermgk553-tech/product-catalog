import axios from 'axios';
import { ref } from 'vue';

export function useProductApi() {
    const isLoading = ref(false);
    const errors = ref({});

    async function request(action) {
        isLoading.value = true;
        errors.value = {};

        try {
            return await action();
        } catch (error) {
            if (error.response?.status === 422) {
                errors.value = error.response.data?.errors ?? {};
            }
            throw error;
        } finally {
            isLoading.value = false;
        }
    }

    function fetchList(params = {}) {
        return request(async () => {
            const { data } = await axios.get('/api/products', { params });
            return data;
        });
    }

    function fetchOne(id) {
        return request(async () => {
            const { data } = await axios.get(`/api/products/${id}`);
            return data.data;
        });
    }

    function create(payload) {
        return request(async () => {
            const { data } = await axios.post('/api/products', payload);
            return data.data;
        });
    }

    function update(id, payload) {
        return request(async () => {
            const { data } = await axios.put(`/api/products/${id}`, payload);
            return data.data;
        });
    }

    function destroy(id) {
        return request(async () => {
            await axios.delete(`/api/products/${id}`);
        });
    }

    function fetchCategories() {
        return request(async () => {
            const { data } = await axios.get('/api/categories');
            return data.data;
        });
    }

    return {
        isLoading,
        errors,
        fetchList,
        fetchOne,
        create,
        update,
        destroy,
        fetchCategories,
    };
}
