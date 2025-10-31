import { reactive, computed } from 'vue';
import axios from 'axios';

// Создаем реактивное состояние
const state = reactive({
  user: null,
  token: localStorage.getItem('auth_token') || null,
  initialized: false,
});

// Computed свойства
const isAuthenticated = computed(() => !!state.user || !!state.token);

// Действия
const initializeAuth = async () => {
  if (state.token) {
    axios.defaults.headers.common['Authorization'] = `Bearer ${state.token}`;
  }
  try {
    const { data } = await axios.get('/user');
    state.user = data.user;
  } catch {
    // Обработка ошибки
  } finally {
    state.initialized = true;
  }
};

const login = async ({ email, password, remember }) => {
  const { data } = await axios.post('/login', { email, password, remember });
  state.token = data.token;
  localStorage.setItem('auth_token', state.token);
  axios.defaults.headers.common['Authorization'] = `Bearer ${state.token}`;
  state.user = data.user;
};

const register = async ({ name, email, password, password_confirmation }) => {
  const { data } = await axios.post('/register', { name, email, password, password_confirmation });
  state.token = data.token;
  localStorage.setItem('auth_token', state.token);
  axios.defaults.headers.common['Authorization'] = `Bearer ${state.token}`;
  state.user = data.user;
};

const logout = async () => {
  await axios.post('/logout');
  localStorage.removeItem('auth_token');
  state.token = null;
  delete axios.defaults.headers.common['Authorization'];
  state.user = null;
};

// Экспортируем все необходимое
export const useAuthStore = () => ({
  // Состояние
  user: computed(() => state.user),
  token: computed(() => state.token),
  initialized: computed(() => state.initialized),
  
  // Computed
  isAuthenticated,
  
  // Действия
  initializeAuth,
  login,
  register,
  logout,
});

// Альтернативный экспорт для прямого доступа
export { state as authState, isAuthenticated, initializeAuth, login, register, logout };