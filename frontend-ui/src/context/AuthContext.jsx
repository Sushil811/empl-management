import React, { createContext, useState, useEffect} from 'react'

import axiosInstance from '../api/axios.js'


export const AuthContext = createContext();

export const AuthProvider = ({children})=>{

    const [user, setUser] = useState(null);
    const [loading, setLoading] = useState(true);

    useEffect(()=>{
        const fetchUser = async()=>{
            const token = localStorage.getItem('auth_token');

            if(token){
                try{
                    const response = await axiosInstance.get('/profile');
                    setUser(response.data.user);

                }catch(error){
                    console.error('Token Invalid or Expired', error);
                    localStorage.removeItem('auth_token');
                }
            }
            setLoading(false);
        };
        fetchUser();
    }, []);

    const login = async(data)=>{
        const response = await axiosInstance.post('/login', data);
        localStorage.setItem('auth_token', response.data.token);
        setUser(response.data.user);
    };

    const logout = ()=>{
        localStorage.removeItem('auth_token');
        setUser(null);
    };

    return(
        <AuthContext.Provider value={{user, loading, login, logout}}>
            {children}
        </AuthContext.Provider>
    );
}