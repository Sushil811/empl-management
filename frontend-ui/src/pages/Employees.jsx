import { useEffect, useState } from 'react';
import axiosInstance from '../api/axios';

export default function Employees() {
    const [employees, setEmployees] = useState([]);

    useEffect(() => {
        fetchEmployees();
    }, []);

    const fetchEmployees = async () => {
        try {
            // Because Laravel returns paginated data, the array is inside response.data.data
            const response = await axiosInstance.get('/employees');
            setEmployees(response.data.data);
        } catch (error) {
            console.error("Error fetching employees", error);
        }
    };

    return (
        <div className="p-8">
            <h1 className="mb-6 text-2xl font-bold">Employee Directory</h1>
            <div className="overflow-hidden bg-white rounded shadow">
                <table className="w-full text-left">
                    <thead className="bg-gray-50 border-b">
                        <tr>
                            <th className="px-6 py-3">Name</th>
                            <th className="px-6 py-3">Email</th>
                            <th className="px-6 py-3">Role</th>
                            <th className="px-6 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        {employees.map(emp => (
                            <tr key={emp.id} className="border-b">
                                <td className="px-6 py-4">{emp.name}</td>
                                <td className="px-6 py-4">{emp.email}</td>
                                <td className="px-6 py-4">{emp.roles[0]}</td>
                                <td className="px-6 py-4">
                                    <span className={`px-2 py-1 text-sm rounded ${emp.status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}`}>
                                        {emp.status}
                                    </span>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </div>
    );
}