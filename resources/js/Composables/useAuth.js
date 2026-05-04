import { computed, ref } from 'vue';
import axios from 'axios';

const TOKEN_KEY = 'product_catalog_token';
const USER_KEY = 'product_catalog_user';

const token = ref(localStorage.getItem(TOKEN_KEY));
const user = ref(parseStoredUser());

function parseStoredUser() {
    const raw = localStorage.getItem(USER_KEY);
    if (!raw) {
        return null;
    }

    try {
        return JSON.parse(raw);
    } catch (error) {
        localStorage.removeItem(USER_KEY);
        return null;
    }
}

function applyAuthHeader(value) {
    if (value) {
        axios.defaults.headers.common.Authorization = `Bearer ${value}`;
    } else {
        delete axios.defaults.headers.common.Authorization;
    }
}

applyAuthHeader(token.value);

export function useAuth() {
    const isAuthenticated = computed(() => Boolean(token.value));

    async function login(credentials) {
        const { data } = await axios.post('/api/login', credentials);
        token.value = data.token;
        user.value = data.user;
        localStorage.setItem(TOKEN_KEY, data.token);
        localStorage.setItem(USER_KEY, JSON.stringify(data.user));
        applyAuthHeader(data.token);
        return data;
    }

    async function logout() {
        try {
            if (token.value) {
                await axios.post('/api/logout');
            }
        } catch (error) {
            // токен мог истечь — продолжаем локальный logout
        }

        token.value = null;
        user.value = null;
        localStorage.removeItem(TOKEN_KEY);
        localStorage.removeItem(USER_KEY);
        applyAuthHeader(null);
    }

    return {
        token,
        user,
        isAuthenticated,
        login,
        logout,
    };
}
