import axios from "axios";

const api = axios.create({
  baseURL: "http://127.0.0.1:8000/api",
});

// إضافة التوكن لكل طلب إذا موجود
api.interceptors.request.use(config => {
  const token = localStorage.getItem("token");
    console.log("Sending token:", token); // <--- تأكدي يظهر في console عند تحميل Quiz.vue

  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
    console.log("Requesting:", config.url, "Token:", token); // للتأكد

  return config;
});

export default api;
