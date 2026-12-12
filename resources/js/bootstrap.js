import axios from 'axios';
window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Realtime: the single Echo client is created in ./echo.js (Reverb).
