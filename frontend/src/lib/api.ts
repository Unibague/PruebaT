import axios from 'axios';

export const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL, // e.g. http://127.0.0.1:8000/api
  timeout: 10000,
});

export interface Contract {
  id: number;
  title: string;
  contractor_name: string;
  amount: number;
  status: 'draft' | 'active' | 'terminated' | 'cancelled';
  start_date: string;
  end_date?: string | null;
  description?: string | null;
}
