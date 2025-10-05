import axios from 'axios';
import Cookies from 'js-cookie';

let csrfTokenTag = document.head.querySelector('meta[name="csrf-token"]');
let csrfToken = csrfTokenTag ? csrfTokenTag.content : '';

const axiosIns = axios.create({
  baseURL: '/api/v1/',
  headers: {
    common: {
      'X-CSRF-TOKEN': csrfToken,
      'X-Requested-With': 'XMLHttpRequest',
    },
  },
  withCredentials: true,
});

const setCSRFToken = () => axios.get('/sanctum/csrf-cookie', { baseURL: '/' });

axiosIns.interceptors.request.use(
  async config => {
    const needsCSRF = ['post', 'put', 'patch', 'delete'].includes(config.method);
    if (needsCSRF && !Cookies.get('XSRF-TOKEN')) {
      await setCSRFToken();
    }
    return config;
  },
  error => Promise.reject(error)
);

axiosIns.interceptors.response.use(
  response => response,
  error => {
    if (error.response && error.response.status === 401) {
      // Handle 401 error if needed
    }
    return Promise.reject(error);
  }
);

export default axiosIns;