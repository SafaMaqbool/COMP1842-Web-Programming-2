import React, { useEffect, useState } from 'react';

const API_URL = 'http://localhost/COMP1842/week12/Rest_Api/api.php'; // change to your actual XAMPP URL

const thStyle = {
  border: '1px solid #ccc',
  padding: '8px',
  textAlign: 'left',
  background: '#f5f5f5',
};

const tdStyle = {
  border: '1px solid #ccc',
  padding: '8px',
  textAlign: 'left',
};

function UsersList({ users, onEdit, onDelete }) {
  return (
    <table style={{ width: '100%', borderCollapse: 'collapse', marginTop: 10 }}>
      <thead>
        <tr>
          <th style={thStyle}>ID</th>
          <th style={thStyle}>Name</th>
          <th style={thStyle}>Email</th>
          <th style={thStyle}>Age</th>
          <th style={thStyle}>Actions</th>
        </tr>
      </thead>
      <tbody>
        {users.length === 0 ? (
          <tr>
            <td colSpan={5} style={tdStyle}>No users found.</td>
          </tr>
        ) : (
          users.map((user) => (
            <tr key={user.id}>
              <td style={tdStyle}>{user.id}</td>
              <td style={tdStyle}>{user.name}</td>
              <td style={tdStyle}>{user.email}</td>
              <td style={tdStyle}>{user.age}</td>
              <td style={tdStyle}>
                <button onClick={() => onEdit(user)}>Edit</button>{' '}
                <button onClick={() => onDelete(user.id)}>Delete</button>
              </td>
            </tr>
          ))
        )}
      </tbody>
    </table>
  );
}

function UserForm({ initialUser, onSave, onCancel }) {
  const [name, setName] = useState(initialUser?.name || '');
  const [email, setEmail] = useState(initialUser?.email || '');
  const [age, setAge] = useState(initialUser?.age || '');

  useEffect(() => {
    setName(initialUser?.name || '');
    setEmail(initialUser?.email || '');
    setAge(initialUser?.age || '');
  }, [initialUser]);

  const handleSubmit = (e) => {
    e.preventDefault();
    onSave({
      id: initialUser?.id,
      name: name.trim(),
      email: email.trim(),
      age: Number(age),
    });
  };

  const isEditing = Boolean(initialUser?.id);

  return (
    <form
      onSubmit={handleSubmit}
      style={{ border: '1px solid #ccc', padding: 10, marginTop: 20 }}
    >
      <h2>{isEditing ? 'Edit User' : 'Add New User'}</h2>

      <div style={{ marginTop: 8 }}>
        <label>
          Name:
          <input
            type="text"
            value={name}
            required
            onChange={(e) => setName(e.target.value)}
            style={{ width: '100%', padding: 6, boxSizing: 'border-box', marginTop: 4 }}
          />
        </label>
      </div>

      <div style={{ marginTop: 8 }}>
        <label>
          Email:
          <input
            type="email"
            value={email}
            required
            onChange={(e) => setEmail(e.target.value)}
            style={{ width: '100%', padding: 6, boxSizing: 'border-box', marginTop: 4 }}
          />
        </label>
      </div>

      <div style={{ marginTop: 8 }}>
        <label>
          Age:
          <input
            type="number"
            value={age}
            required
            min="0"
            onChange={(e) => setAge(e.target.value)}
            style={{ width: '100%', padding: 6, boxSizing: 'border-box', marginTop: 4 }}
          />
        </label>
      </div>

      <div style={{ marginTop: 12 }}>
        <button type="submit">{isEditing ? 'Update' : 'Create'}</button>{' '}
        {isEditing && (
          <button type="button" onClick={onCancel}>
            Cancel
          </button>
        )}
      </div>
    </form>
  );
}

function App() {
  const [users, setUsers] = useState([]);
  const [editingUser, setEditingUser] = useState(null);
  const [message, setMessage] = useState('');
  const [messageType, setMessageType] = useState('success');
  const [loading, setLoading] = useState(false);

  const showMessage = (text, type = 'success') => {
    setMessage(text);
    setMessageType(type);
    if (text) {
      setTimeout(() => setMessage(''), 4000);
    }
  };

  const fetchUsers = async () => {
    try {
      setLoading(true);
      const res = await fetch(API_URL);
      const data = await res.json();
      setUsers(Array.isArray(data) ? data : []);
    } catch (err) {
      console.error(err);
      showMessage('Failed to load users', 'error');
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchUsers();
  }, []);

  const handleSaveUser = async (user) => {
    const isEditing = Boolean(user.id);
    const method = isEditing ? 'PUT' : 'POST';
    const url = isEditing ? `${API_URL}?id=${encodeURIComponent(user.id)}` : API_URL;

    try {
      const res = await fetch(url, {
        method,
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          name: user.name,
          email: user.email,
          age: user.age,
        }),
      });
      const data = await res.json();
      showMessage(data.message || (isEditing ? 'User updated' : 'User created'), 'success');
      setEditingUser(null);
      fetchUsers();
    } catch (err) {
      console.error(err);
      showMessage('Failed to save user', 'error');
    }
  };

  const handleDeleteUser = async (id) => {
    if (!window.confirm('Are you sure you want to delete this user?')) return;

    try {
      const res = await fetch(`${API_URL}?id=${encodeURIComponent(id)}`, {
        method: 'DELETE',
      });
      const data = await res.json();
      showMessage(data.message || 'User deleted', 'success');
      fetchUsers();
    } catch (err) {
      console.error(err);
      showMessage('Failed to delete user', 'error');
    }
  };

  return (
    <div style={{ fontFamily: 'Arial, sans-serif', maxWidth: 900, margin: '20px auto' }}>
      <h1>Users Management- ReactJS Version</h1>

      <button onClick={fetchUsers} disabled={loading}>
        {loading ? 'Loading…' : 'Refresh Users'}
      </button>

      {message && (
        <div
          style={{
            marginTop: 10,
            padding: 8,
            border: '1px solid',
            borderColor: messageType === 'success' ? '#5cb85c' : '#d9534f',
            background: messageType === 'success' ? '#e0ffe0' : '#ffe0e0',
          }}
        >
          {message}
        </div>
      )}

      <UsersList
        users={users}
        onEdit={(user) => setEditingUser(user)}
        onDelete={handleDeleteUser}
      />

      <UserForm
        initialUser={editingUser}
        onSave={handleSaveUser}
        onCancel={() => setEditingUser(null)}
      />
    </div>
  );
}

export default App;
