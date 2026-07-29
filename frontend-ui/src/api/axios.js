import axios from 'axios';

const axiosInstance = axios.create({
    baseURL: 'http://localhost:8000/api/v1', // Replace with your Laravel API base URL
    headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
    }
})

// Axios Interceptor: Runs before every request is sent
axiosInstance.interceptors.request.use((config)=>{
    const token = localStorage.getItem('token'); // Get the token from local storage
    if(token){
        config.headers.Autherization = `Bearer ${token}`; // Add the token to the request headers
    }
    return config;
}, (error)=>{
    return Promise.reject(error);
})


export default axiosInstance