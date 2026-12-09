import { useState } from 'react';

// A component is a JavaScript function that returns what to show (JSX)
function Joke({ text, author }) {
  return (
    <blockquote style={{ background: '#eef2ff', borderLeft: '5px solid #1e3a8a', padding: 10 }}>
      {text} <i>(by {author})</i>
    </blockquote>
  );
}

function App() {
  // state: data that can change. When it changes, React redraws the page for us
  const [likes, setLikes] = useState(0);
  const [jokes, setJokes] = useState([
    { id: 1, text: 'Why do programmers prefer dark mode? Because light attracts bugs.', author: 'Tom' },
    { id: 2, text: 'Why did the developer go broke? He used up all his cache.', author: 'Ali' },
  ]);
  const [newJoke, setNewJoke] = useState('');

  const addJoke = (e) => {
    e.preventDefault();                       // stop the form reloading the page
    if (newJoke.trim() === '') return;
    setJokes([...jokes, { id: Date.now(), text: newJoke, author: 'You' }]);
    setNewJoke('');
  };

  return (
    <div style={{ fontFamily: 'Arial, sans-serif', maxWidth: 700, margin: '20px auto' }}>
      <h1>Jokes in React</h1>

      <button onClick={() => setLikes(likes + 1)}>Likes: {likes}</button>

      <p>{jokes.length} jokes</p>
      {jokes.map((joke) => (
        <Joke key={joke.id} text={joke.text} author={joke.author} />
      ))}

      <form onSubmit={addJoke}>
        <input
          type="text"
          value={newJoke}
          placeholder="Type a joke"
          onChange={(e) => setNewJoke(e.target.value)}
        />
        <button type="submit">Add joke</button>
      </form>
    </div>
  );
}

export default App;
