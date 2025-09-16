import React, { useState, useEffect } from 'react';
import ReactDOM from 'react-dom';

function Example() {
    const [firstName, setFirstName] = useState('');
    const [lastName, setLastName] = useState('');
    const [data, setData] = useState([]);
    const [editingId, setEditingId] = useState(null);

    useEffect(() => {
        handleFetchData();
    }, []);

    const handleSubmit = async (e) => {
        e.preventDefault();

        const url = editingId
            ? `/api/update-data/${editingId}`
            : '/api/save-data';

        const method = editingId ? 'PUT' : 'POST';

        try {
            const response = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                },
                body: JSON.stringify({ firstName, lastName }),
            });

            if (response.ok) {
                alert(editingId ? 'Updated successfully!' : 'Saved successfully!');
                setFirstName('');
                setLastName('');
                setEditingId(null);
                handleFetchData();
            } else {
                alert('Something went wrong.');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('An error occurred.');
        }
    };

    const handleFetchData = async () => {
        try {
            const response = await fetch('/fetch-data');
            if (response.ok) {
                const result = await response.json();
                setData(result);
            } else {
                alert('Failed to fetch data.');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('An error occurred while fetching data.');
        }
    };

    const handleEdit = (item) => {
        setFirstName(item.first_name);
        setLastName(item.last_name);
        setEditingId(item.id);
    };

    const handleDelete = async (id) => {
        if (!confirm('Are you sure you want to delete this record?')) return;

        try {
            const response = await fetch(`/api/delete-data/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                },
            });

            if (response.ok) {
                alert('Record deleted.');
                handleFetchData();
            } else {
                alert('Failed to delete.');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('An error occurred.');
        }
    };

    return (
        <div className="card shadow-sm p-4 border border-secondary" style={{ fontFamily: 'EB Garamond, serif', backgroundColor: '#fffefc' }}>
            <h2 className="text-center mb-4 text-dark"> {editingId ? 'Edit Data' : 'Submit Your Data'}</h2>

            <form onSubmit={handleSubmit}>
                <div className="mb-3">
                    <label htmlFor="firstName" className="form-label text-dark fw-bold">First Name:</label>
                    <input
                        type="text"
                        id="firstName"
                        className="form-control border-dark"
                        value={firstName}
                        onChange={(e) => setFirstName(e.target.value)}
                        required
                    />
                </div>
                <div className="mb-3">
                    <label htmlFor="lastName" className="form-label text-dark fw-bold">Last Name:</label>
                    <input
                        type="text"
                        id="lastName"
                        className="form-control border-dark"
                        value={lastName}
                        onChange={(e) => setLastName(e.target.value)}
                        required
                    />
                </div>
                <button type="submit" className="btn btn-outline-success w-100 fw-bold">
                    {editingId ? '✏️ Update' : ' Save'}
                </button>
                {editingId && (
                    <button type="button" className="btn btn-outline-secondary w-100 mt-2" onClick={() => {
                        setFirstName('');
                        setLastName('');
                        setEditingId(null);
                    }}>
                        ❌ Cancel Edit
                    </button>
                )}
            </form>

            <div className="table-responsive mt-4">
                <h4 className="mb-3 text-dark"> Stored Records</h4>
                <table className="table table-bordered border-dark table-striped">
                    <thead className="table-secondary">
                        <tr>
                            <th>#</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        {data.map((item) => (
                            <tr key={item.id}>
                                <td>{item.id}</td>
                                <td>{item.first_name}</td>
                                <td>{item.last_name}</td>
                                <td>{new Date(item.created_at).toLocaleString()}</td>
                                <td>
                                    <button className="btn btn-sm btn-warning me-2" onClick={() => handleEdit(item)}>Edit</button>
                                    <button className="btn btn-sm btn-danger" onClick={() => handleDelete(item.id)}>Delete</button>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </div>
    );
}

export default Example;

if (document.getElementById('example')) {
    ReactDOM.render(<Example />, document.getElementById('example'));
}
