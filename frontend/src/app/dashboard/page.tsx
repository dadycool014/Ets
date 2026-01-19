'use client';

import { useEffect, useState, useCallback } from 'react';
import api from '@/lib/api';
import { useRouter } from 'next/navigation';

interface Reservation {
  id: string;
  session: {
    language: string;
    date: string;
    time: string;
    location: string;
  };
  reservationDate: string;
}

interface Session {
  id: string;
  language: string;
  date: string;
  time: string;
  location: string;
  capacity: number;
}

export default function Dashboard() {
  const [reservations, setReservations] = useState<Reservation[]>([]);
  const [sessions, setSessions] = useState<Session[]>([]);
  const [user, setUser] = useState<{ name: string; email: string } | null>(null);
  const [page, setPage] = useState(1);
  const [totalPages, setTotalPages] = useState(1);
  const limit = 5;
  const router = useRouter();

  const fetchSessions = useCallback(async (pageNumber: number) => {
    try {
      const response = await api.get(`/sessions?page=${pageNumber}&limit=${limit}`);
      setSessions(response.data.data);
      setTotalPages(Math.ceil(response.data.total / limit));
    } catch (err) {
      console.error('Failed to fetch sessions', err);
    }
  }, [limit]);

  const fetchReservations = useCallback(async () => {
    try {
      const response = await api.get('/reservations');
      setReservations(response.data);
    } catch (err) {
      console.error('Failed to fetch reservations', err);
    }
  }, []);

  useEffect(() => {
    const fetchUser = async () => {
      try {
        const userRes = await api.get('/users/me');
        setUser(userRes.data);
        await fetchReservations();
        await fetchSessions(page);
      } catch (err) {
        router.push('/login');
      }
    };

    fetchUser();
  }, [router, page, fetchSessions, fetchReservations]);

  const handleBook = async (sessionId: string) => {
    try {
      await api.post('/reservations', { sessionId });
      await fetchReservations();
      alert('Session booked successfully!');
    } catch (err: any) {
      alert(err.response?.data?.message || 'Failed to book session');
    }
  };

  const handleCancel = async (reservationId: string) => {
    try {
      await api.delete(`/reservations/${reservationId}`);
      await fetchReservations();
      alert('Reservation cancelled successfully!');
    } catch (err: any) {
      alert(err.response?.data?.message || 'Failed to cancel reservation');
    }
  };

  const handleLogout = () => {
    localStorage.removeItem('token');
    router.push('/login');
  };

  if (!user) return <div>Loading...</div>;

  return (
    <div className="min-h-screen p-8">
      <div className="flex justify-between items-center mb-8">
        <h1 className="text-3xl font-bold">Welcome, {user.name}</h1>
        <button
          onClick={handleLogout}
          className="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded"
        >
          Logout
        </button>
      </div>

      <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div>
          <h2 className="text-2xl font-bold mb-4">Available Sessions</h2>
          <div className="space-y-4">
            {sessions.map((session) => (
              <div key={session.id} className="border p-4 rounded shadow">
                <p><strong>Language:</strong> {session.language}</p>
                <p><strong>Date:</strong> {session.date} at {session.time}</p>
                <p><strong>Location:</strong> {session.location}</p>
                <p><strong>Capacity:</strong> {session.capacity}</p>
                <button
                  onClick={() => handleBook(session.id)}
                  className="mt-2 bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-3 rounded"
                >
                  Book
                </button>
              </div>
            ))}
            {sessions.length === 0 && <p>No sessions available.</p>}
          </div>

          {/* Pagination Controls */}
          <div className="mt-4 flex justify-center space-x-2">
            <button
              disabled={page <= 1}
              onClick={() => setPage(p => p - 1)}
              className="px-3 py-1 border rounded disabled:opacity-50"
            >
              Previous
            </button>
            <span className="px-3 py-1">Page {page} of {totalPages || 1}</span>
            <button
              disabled={page >= totalPages}
              onClick={() => setPage(p => p + 1)}
              className="px-3 py-1 border rounded disabled:opacity-50"
            >
              Next
            </button>
          </div>
        </div>

        <div>
          <h2 className="text-2xl font-bold mb-4">My Reservations</h2>
          <div className="space-y-4">
            {reservations.map((reservation) => (
              <div key={reservation.id} className="border p-4 rounded shadow bg-gray-50">
                <p><strong>Language:</strong> {reservation.session.language}</p>
                <p><strong>Date:</strong> {reservation.session.date} at {reservation.session.time}</p>
                <p><strong>Location:</strong> {reservation.session.location}</p>
                <button
                  onClick={() => handleCancel(reservation.id)}
                  className="mt-2 bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-3 rounded"
                >
                  Cancel
                </button>
              </div>
            ))}
            {reservations.length === 0 && <p>No reservations yet.</p>}
          </div>
        </div>
      </div>

      <div className="mt-8">
          <h2 className="text-2xl font-bold mb-4">Profile</h2>
          <div className="border p-4 rounded shadow max-w-md">
              <p><strong>Name:</strong> {user.name}</p>
              <p><strong>Email:</strong> {user.email}</p>
              <button
                onClick={() => router.push('/profile')}
                className="mt-2 bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded"
              >
                  Edit Profile
              </button>
          </div>
      </div>
    </div>
  );
}
