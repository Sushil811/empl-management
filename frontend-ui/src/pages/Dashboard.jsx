import { useContext } from 'react';
import { AuthContext } from '../context/AuthContext';
import { useNavigate } from 'react-router-dom';

export default function Dashboard() {
    const { user, logout } = useContext(AuthContext);
    const navigate = useNavigate();

    const handleLogout = async () => {
        await logout();
        navigate('/login');
    };

    return (
        <div className="min-h-screen p-8 bg-gray-50">
            <div className="p-6 bg-white rounded shadow">
                <h1 className="text-3xl font-bold">Dashboard</h1>
                <p className="mt-2 text-gray-600">Welcome back, {user?.name}</p>
                <button 
                    onClick={handleLogout} 
                    className="px-4 py-2 mt-4 text-white bg-red-600 rounded hover:bg-red-700"
                >
                    Logout
                </button>
            </div>
        </div>
    );
}