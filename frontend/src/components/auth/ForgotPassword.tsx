import React, { useState } from 'react';
import { Link } from 'react-router-dom';
import './Auth.css';

const ForgotPassword: React.FC = () => {
  const [email, setEmail] = useState('');
  const [isSubmitted, setIsSubmitted] = useState(false);

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    // Logique de réinitialisation du mot de passe à implémenter plus tard
    console.log('Demande de réinitialisation pour:', email);
    setIsSubmitted(true);
  };

  if (isSubmitted) {
    return (
      <div className="auth-container">
        <div className="auth-card">
          <div className="auth-header">
            <h1 className="auth-title">SenTransport</h1>
            <h2 className="auth-subtitle">Email envoyé</h2>
          </div>
          
          <div className="success-message">
            <p>
              Un email de réinitialisation a été envoyé à <strong>{email}</strong>.
            </p>
            <p>
              Veuillez vérifier votre boîte de réception et suivre les instructions.
            </p>
          </div>

          <div className="auth-footer">
            <Link to="/login" className="auth-link">
              Retour à la connexion
            </Link>
          </div>
        </div>
      </div>
    );
  }

  return (
    <div className="auth-container">
      <div className="auth-card">
        <div className="auth-header">
          <h1 className="auth-title">SenTransport</h1>
          <h2 className="auth-subtitle">Mot de passe oublié</h2>
        </div>
        
        <form className="auth-form" onSubmit={handleSubmit}>
          <div className="form-group">
            <label htmlFor="email">Email</label>
            <input
              type="email"
              id="email"
              value={email}
              onChange={(e) => setEmail(e.target.value)}
              placeholder="Entrez votre email"
              required
            />
          </div>

          <p className="form-help">
            Entrez votre adresse email et nous vous enverrons un lien pour réinitialiser votre mot de passe.
          </p>

          <button type="submit" className="auth-button">
            Envoyer le lien de réinitialisation
          </button>
        </form>

        <div className="auth-footer">
          <Link to="/login" className="auth-link">
            Retour à la connexion
          </Link>
        </div>
      </div>
    </div>
  );
};

export default ForgotPassword;
