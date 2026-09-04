<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Hemma · Smart Inventory Assistant</title>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --hemma-dark:       #2D2D2D;
      --hemma-dark-mid:   #404040;
      --hemma-dark-light: #555555;
      --hemma-terra:     #C2703D;
      --hemma-terra-dim: #A85E30;
      --bg:              #F7F4F0;
      --surface:         #ffffff;
      --surface2:        #F2EDE8;
      --border:          #E0D8D0;
      --text:            #1A1A1A;
      --text-muted:      #5C5550;
      --text-light:      #8C8680;
      --success:         #2E7D52;
      --warn:            #B85C00;
      --danger:          #C0392B;
      --radius:          8px;
    }

    html, body { height: 100%; }
    body {
      font-family: 'Noto Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      background: var(--bg);
      color: var(--text);
      display: flex;
      flex-direction: column;
    }

    /* ── Header ── */
    header {
      background: var(--hemma-dark);
      padding: 0 24px;
      display: flex;
      align-items: center;
      gap: 16px;
      flex-shrink: 0;
      height: 64px;
    }
    /* .wordmark removed — replaced by Hemma logo image */
    .header-divider {
      width: 1px; height: 28px;
      background: rgba(255,255,255,0.2);
    }
    .header-title {
      color: white;
      font-size: 15px;
      font-weight: 600;
    }
    .header-sub {
      color: rgba(255,255,255,0.6);
      font-size: 12px;
      margin-top: 1px;
    }
    .status {
      margin-left: auto;
      display: flex; align-items: center; gap: 7px;
      background: rgba(255,255,255,0.1);
      border-radius: 20px;
      padding: 5px 12px;
      font-size: 12px;
      color: rgba(255,255,255,0.8);
    }
    .status-dot {
      width: 7px; height: 7px; border-radius: 50%;
      background: var(--hemma-terra);
      box-shadow: 0 0 6px var(--hemma-terra);
      animation: pulse 2s infinite;
    }
    @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.4} }

    /* ── Layout ── */
    .main { display: flex; flex: 1; overflow: hidden; }

    /* ── Sidebar ── */
    .sidebar {
      width: 230px; flex-shrink: 0;
      background: var(--hemma-dark);
      padding: 16px 12px;
      display: flex; flex-direction: column; gap: 4px;
      overflow-y: auto;
    }
    .sidebar-label {
      font-size: 10px; font-weight: 700;
      letter-spacing: 0.12em; text-transform: uppercase;
      color: rgba(255,255,255,0.4);
      padding: 4px 10px; margin: 10px 0 4px;
    }
    .sidebar-label:first-child { margin-top: 0; }
    .sug-btn {
      width: 100%; text-align: left;
      background: transparent;
      border: 1px solid transparent;
      border-radius: 6px; padding: 9px 12px;
      font-size: 13px; color: rgba(255,255,255,0.75);
      cursor: pointer; transition: all 0.15s;
      display: flex; align-items: center; gap: 9px;
      font-family: inherit;
    }
    .sug-btn:hover {
      background: rgba(255,218,26,0.12);
      border-color: rgba(255,218,26,0.25);
      color: var(--hemma-terra);
    }
    .sug-icon { font-size: 15px; flex-shrink: 0; }

    /* ── Chat area ── */
    .chat-wrap { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
    #chat {
      flex: 1; overflow-y: auto; padding: 24px 28px;
      display: flex; flex-direction: column; gap: 16px;
      scroll-behavior: smooth;
    }
    #chat::-webkit-scrollbar { width: 5px; }
    #chat::-webkit-scrollbar-track { background: transparent; }
    #chat::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }

    /* ── Messages ── */
    .msg-wrap { display: flex; flex-direction: column; max-width: 78%; }
    .msg-wrap.user { align-self: flex-end; align-items: flex-end; }
    .msg-wrap.bot  { align-self: flex-start; align-items: flex-start; }
    .msg-wrap.system { align-self: flex-start; align-items: flex-start; }
    .msg-label {
      font-size: 11px; color: var(--text-light);
      margin-bottom: 5px; padding: 0 4px;
      display: flex; align-items: center; gap: 6px;
    }
    .msg-label-dot {
      width: 16px; height: 16px; border-radius: 3px;
      background: var(--hemma-terra);
      display: flex; align-items: center; justify-content: center;
      font-size: 9px; font-weight: 900; color: white;
      letter-spacing: 0;
      font-family: 'Arial Black', sans-serif;
    }
    .bubble {
      padding: 12px 16px; border-radius: var(--radius);
      font-size: 14px; line-height: 1.65; white-space: pre-wrap;
      word-break: break-word;
    }
    .bubble.user {
      background: var(--hemma-dark);
      color: white;
      border-bottom-right-radius: 2px;
    }
    .bubble.bot {
      background: var(--surface);
      border: 1px solid var(--border);
      color: var(--text);
      border-bottom-left-radius: 2px;
    }
    .bubble.system {
      background: #FBEEE4;
      border: 1px solid var(--hemma-terra);
      color: var(--hemma-terra-dim);
      border-bottom-left-radius: 2px;
      font-weight: 600;
    }

    /* ── Typing ── */
    .typing {
      align-self: flex-start;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius); border-bottom-left-radius: 2px;
      padding: 14px 18px;
      display: flex; gap: 5px; align-items: center;
    }
    .typing span {
      width: 7px; height: 7px; border-radius: 50%;
      background: var(--hemma-dark);
      animation: bounce 1.2s infinite; display: inline-block;
    }
    .typing span:nth-child(2) { animation-delay: 0.2s; }
    .typing span:nth-child(3) { animation-delay: 0.4s; }
    @keyframes bounce {
      0%,60%,100%{transform:translateY(0);opacity:0.4}
      30%{transform:translateY(-7px);opacity:1}
    }

    /* ── Welcome ── */
    .welcome {
      align-self: center; text-align: center;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 12px; padding: 32px 36px;
      max-width: 440px; margin: auto;
    }
    .welcome-badge {
      display: inline-block;
      background: var(--hemma-terra);
      color: var(--hemma-dark);
      font-size: 22px; font-weight: 900;
      letter-spacing: 4px;
      padding: 6px 16px; border-radius: 4px;
      margin-bottom: 16px;
      font-family: 'Arial Black', sans-serif;
    }
    .welcome h2 { font-size: 17px; font-weight: 700; margin-bottom: 8px; color: var(--hemma-dark); }
    .welcome p  { font-size: 13px; color: var(--text-muted); line-height: 1.6; }

    /* ── Input ── */
    .input-area {
      padding: 14px 24px 18px;
      background: var(--surface);
      border-top: 2px solid var(--hemma-terra);
      flex-shrink: 0;
    }
    .input-row {
      display: flex; gap: 10px; align-items: flex-end;
      background: var(--surface2);
      border: 1.5px solid var(--border);
      border-radius: 8px; padding: 8px 8px 8px 16px;
      transition: border-color 0.2s;
    }
    .input-row:focus-within { border-color: var(--hemma-dark); }
    #msg-input {
      flex: 1; background: transparent; border: none; outline: none;
      color: var(--text); font-size: 14px; resize: none;
      max-height: 120px; min-height: 24px; line-height: 1.5;
      font-family: inherit;
    }
    #msg-input::placeholder { color: var(--text-light); }
    #send-btn {
      width: 38px; height: 38px; border-radius: 6px; flex-shrink: 0;
      background: var(--hemma-dark);
      border: none; cursor: pointer; color: var(--hemma-terra);
      font-size: 16px; font-weight: bold;
      display: flex; align-items: center; justify-content: center;
      transition: transform 0.15s, background 0.15s;
    }
    #send-btn:hover { background: var(--hemma-dark-mid); transform: scale(1.05); }
    #send-btn:active { transform: scale(0.97); }
    #send-btn:disabled { opacity: 0.4; cursor: not-allowed; transform: none; }
    .input-hint { font-size: 11px; color: var(--text-light); margin-top: 7px; text-align: center; }
  </style>
</head>
<body>

<header>
  <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAABLAAAADgCAYAAAAT4J8rAAAABmJLR0QA/wD/AP+gvaeTAAAgAElEQVR4nOzdd3hU1dbH8e+emfSE3osgHQQBlaIUwYpeGypYEdtFrxXFgsqrqCiIYG9YuGJFRbEXVFSkSVFQUQRUlN5LEkiZmfX+keC1hJKZk8wk+X2eJ4+SzFlnnbOTMzNr9l4HRERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERERKSicLFOQERi5w1Lq9WXLF+k26eRbXVI3/qLI9fLvKIx3K6uchsPJEceIZtnuCr7Yjc+07usREREREREJBqBWCcgIjFi2Ulh6i4BKkcaYgdmG6l1Kqx/08PMopJE5nPAiZFHSGYjGY8AV3qVk4iIiIiIiEQn4pkXIiIiIiIiIiIipUEFLBERERERERERiWsqYImIiIiIiIiISFxTAUtEREREREREROKaClgiIiIiIiIiIhLXVMASEREREREREZG4pgKWiIiIiIiIiIjEtUCsE5DiMzMf0BFoVfitxcA3zrlw7LISERERERERESkZKmCVMWZ2OjASaPa3Hy0zs5ucc5NikJaIiIiIiIiISInREsIywswCZjYKeI1/Fq8o/N5rZjbOzBJLNzsRERERERERkZKjAlYZYGY1gCnAjfvw8EHAVDOrXbJZiYiIiIiIiIiUDhWw4pyZtQfmAr2LsVk3YJ6ZdSqZrERERERERERESo8KWHHMzPoDM4HGEWzeAJhmZud5mpSIiIiIiIiISClTASsOmZkzs+HARCA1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" alt="Hemma" style="height:36px;object-fit:contain;flex-shrink:0;">
  <div class="header-divider"></div>
  <div>
    <div class="header-title">Smart Inventory Assistant</div>
    <div class="header-sub">Gestión inteligente de inventario</div>
  </div>
  <div class="status">
    <div class="status-dot"></div>
    Airtable · en tiempo real
  </div>
</header>

<div class="main">

  <aside class="sidebar">
    <div class="sidebar-label">Inventario</div>
    <button class="sug-btn" onclick="send('¿Qué productos tienen bajo stock?')">
      <span class="sug-icon">⚠️</span> Bajo stock
    </button>
    <button class="sug-btn" onclick="send('Mostrar productos críticos')">
      <span class="sug-icon">🚨</span> Productos críticos
    </button>
    <button class="sug-btn" onclick="send('Consultar estado del inventario')">
      <span class="sug-icon">📊</span> Estado general
    </button>

    <div class="sidebar-label">Categorías Hemma</div>
    <button class="sug-btn" onclick="send('Mostrar productos de Almacenamiento')">
      <span class="sug-icon">🗄️</span> Almacenamiento
    </button>
    <button class="sug-btn" onclick="send('Mostrar sillas y sillones')">
      <span class="sug-icon">🪑</span> Sillas y sillones
    </button>
    <button class="sug-btn" onclick="send('Mostrar productos de Iluminación')">
      <span class="sug-icon">💡</span> Iluminación
    </button>
    <button class="sug-btn" onclick="send('Mostrar productos de Organización')">
      <span class="sug-icon">📦</span> Organización
    </button>
    <button class="sug-btn" onclick="send('Mostrar productos de Cocina')">
      <span class="sug-icon">🍽️</span> Cocina
    </button>

    <div class="sidebar-label">Operaciones</div>
    <button class="sug-btn" onclick="send('Registrar incidencia operativa')">
      <span class="sug-icon">🔧</span> Registrar incidencia
    </button>
    <button class="sug-btn" onclick="send('¿Cuánto vale el inventario total?')">
      <span class="sug-icon">💰</span> Valor del inventario
    </button>
    <button class="sug-btn" onclick="send('¿Qué productos necesitan reposición?')">
      <span class="sug-icon">🔄</span> Reposición
    </button>
    <button class="sug-btn" onclick="escalateToManager()" aria-label="Hablar con un encargado">
      <span class="sug-icon">🧑‍💼</span> Hablar con un encargado
    </button>
  </aside>

  <div class="chat-wrap">
    <div id="chat">
      <div class="welcome">
        <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAQAAAAEACAYAAABccqhmAAAABmJLR0QA/wD/AP+gvaeTAAAWPUlEQVR4nO3de3gV9ZkH8O87J/cACSEJt0gIcr8JFReR5JBYFrRVu+0KT1t9rPZRRBFI1N6s3Y1au9oKRFCkla6W7rOr8NinuDy1YpHcAGlRRBRBvEAkckmAACEhlzO//QPCcgnkJGdmfuec3/fzFzmZeeeFcL6ZmTPvjCACrZwxw5eRVZNjBeyhlmUPBzBUQQYqJSkiKhlAMgQ9oZAMIE5vtxQFjkFgQ6EGwCEAB5TIZxbsXbCxo7VnzLaC4tJTupvsCtHdQDDemTuxR0tM7BRlSwGAfAhGgW9sCh8tAN4XqI22ba09FZdQNv2ZtSd1NxWMsA2A8vl5YyH4LoDrAUwA4NPcElGwmqCwTlmy0lbW6oKS0jrdDV1KWAXAxqJJaQH4blVK7gAwWXc/RA5ohshqW8mi/JKyTbqbuVBYBEBFUe5UZUsRBNMAxOjuh8gllUpkiZ1i/amguLRVdzOAxgBQgJTP998soh4BMFFXH0Qa7APw2IHqPi/NXLUqoLMRzwPgzBt/poj6OYAxXm+fKFwI1IcQ/ChvUeVf9fXgofXz8kfHWK1LFSTPy+0ShTOBegsWfpS3sHKb99v2wJZZVyedTEr+sUD9DPz4jqg9rUpkQXrK4X8bVfxRs1cbdT0AKubn3qREXgCQ5fa2iKLAe5bYd+Qu2vCRFxtzLQDWF+fHWHX2owL1CwCWW9shijoKpwSqeP9XfZ9x+yShKwFQ9oA/R2LUKwD+yY36RIZ4MwDfd928kMjxACgvzPsXAC8BSHW6NpGBdilbbp6yuHy3G8Ud3TUvK/TPAfAa+OYncsow8anNFUW5U90o7kgAKEDKCv2/FKjnnKpJRGco9FRK3igvzLvP6dIhHwKsnDHD17f//ucV5F4nGiKiSxOoR/NKKp90rl4IVs6Y4euTdfB/oNQMpxoiostTIj+bsqj8KSdqdXl3XQHSJ+vAC3zzE3lLlPqPisLcf3eiVpcDoLzQ/wQU7nGiCSLqHAUpLpvvfzTUOl06BKgoyr1fKXk+1I0TUWhE1L15iyp/1+X1O7vCmc/5XwPP9hOFg2aBmp5XUlnalZU7FQCV83MH2CJbAaR1ZWNE5IpjAduXW7C49MPOrhj0b/GPikfF2SKrwDc/UbhJ8VmBP69/KD+9sysGHQCH69KeBq/tJwpXV/paA39UndyrD+pOuxVFuTcDUoIwuYcgEbVDMHjvpIFHX35n7+bgV+nAlllXJzUkJe0AkB1Sc0TkhSYfAtdOLtn4fjALd3gI0JiY+Dj45ieKFPEB+Fauvz+/WzALXzYA1s/LH61E5jnTFxF5ZIgvLvCrYBa8ZAAoQHxWYAmAWMfaIiKv3F/2oH98RwtdMgDK5/tnAsh3siMi8oxPbPW8Kr78Xn6731SAnLlvPxFFrknlR/13XW6Bdj8FKJvvv0VErXanJyLyUG2MtA67btGmI+19s909ALHUT9ztiYg8kt6qYh6+1Dcv2gOoKMqdqpS85W5PROShegQwyL+koubCb1y0B6BsKfKmJyLySDflk/ntfeO8PYC/zZ/YO07i9oGP6CaKNsdjpDXnwnMB5+0BxEvsbeCbnyga9WhRsRdd1HdeACjIHd71Q0ReEqXu3TLr6vMu7DsbAOvn5Y8GcJXnXRGRNwR9GpMTbzj3pbMB4JPA97zviIi8pJTcfe7X/38IIHDl0UNEFFa+UfnA5H5tX1gA8NZPpqYA+Jq2lojIKzG2z7qt7QsLABKaT/nBs/9EZhB8s+2PFgAoWwr0dUNEHpt8Zq//7DmAfH29EJHHYuKamr8OANbKGTN8EIzU3REReUdE3QAAVkZWTQ6AeM39EJG3pgKA5VOBYbo7ISKPKQxcX5ifagkUA4DIPGLZ9kjLhsUAIDKQ5bNHWwLFe/4TGUhBxlgAeuhuhIg0UBhiCVR33X0QkRaploIwAIjMlGoBYAAQGUhBpVoAgnqIIBFFF4GkWgDidDdCRFrEd/h4cCKKXgwAIoMxAIgMxgAgMhhvA2YisdAtawiSMgcAABoOVaF+325A2ZobI68xAAyTflU+Bt50LxLT+5/3emNtNfas+S1qt5XqaYy0kPLCPKW7CXKfWD4M/MbdyPr6bZdd7sCm1/Hpa89CBVo86ox04h6AAWKTUzD8zseROnh8h8v2mXQLkvrkYMdLj6LlxFEPuiOdeBIwyiX3G4xxD74Y1Ju/TY+cMRj/4HJ0HzDcxc4oHDAAoljGuAKMm78UCWl9Or1ufGoGxs59DpnX3NDxwhSxeAgQjUSQPf1ODJh2JyDS5TJWTByGff8RdM8ais9XPwdl81OCaMMAiDK++CQMu/1R9Bqd61jNfv5bkZh5BXaueAytjfWO1SX9eAgQRRIzsjCucJmjb/42PYdPxLii3yGpz0DHa5M+DIAo4cUb1M2AIT0YAFGgv/9WjLrnacQkun9rB198Ekb+8Elk33BXSOcXKDzwHEAEs2LiMGTmw96fqRfBgOl3ITEzG5+88hTs5lPebp8cwwCIUHEpGRj5wye1flafMf56JPUegB2/fwSnjhzQ1gd1HQ8BIlCPnDEY/9CLYXGhTlcuNKLwwQCIMH0m3YKxc0oQ1z1NdytnxSanYPR9C9HPf6vuVqiTeAgQIcQXgyu/Mx99r/uWYzVr3vsbACDja1NDriWWD1d+ex6Semfjsz89CxVoDbkmuY8BEAE6M8wTFKVQtfZl7H3zZUApnNi7AznfegBihb5D2Pe6byG57yAOE0UI313XZhfrboIuLbnfYIyZ8yy69R/iSL1AUwN2/qEY+ze+fva1E3t34ETVx0gbdR2s2NBvEh3fszcyxk/F8S8+QPOx2pDrkXsYAGEsY1wBRt39FGK7pTpSr7FmH7YvLcTxL7Zf9L1TtdU4vK0UqUMnOLK9mIRkZF4zHU11h3Dyq09DrkfuYACEIxFk33AXrvxOISQm1pGSR3duxoe/fRhNdTWXXKa14QQObXkTSX0Gnr1dWCjE8iF9TB5ik7qj7pN/AIr3ngk3DIAw44tPwogfPHb6ZJ8TV9ophX1v/zd2v/o07JamjhcPtKDm/bdhtzSj55CrHemhe/ZIdM8egSM7NsFubQ65HjmHARBGEjOyMOa+RUgZNNaRenZrMz555WlUl77a6d++x7/YjsaDe9Fz5CRYvtDPFSemZyF97BTU7X4XLfV1IdcjZzAAwkTP4RMxevYCxPfMdKReU10NPlz2MI7u3NzlGg0H9uDIjk3oOWKiI3MGsck90Pua6Wg4sAeNh6pCrkehYwCEgf7+WzH0+z+HLy7ekXrHv9iO7S8U4lTNvpBrtZw4gpp330S3K4YjoVffkOtZMbHIGH89RATHPtsWcj0KDQNAIysmDkO/+xNkff02iEOTdQc2vY6P//AYAqdOOlIPAOyWJtS8+xasmFj0cOLwRAQpg8cjKTMbRz5+hxcNacQA0CQuJQOjZy9A2shrHamn7AA+//Nz2PuX5e484EMp1H3yLpqPH0ba8Gsgli/kksl9c9Br1CQc3bmZdxrShAGgQY+cMRhz/yIkZV7hSL2Wk8ewY/lPUbP1bUfqXU79vl2o270VaSMnwRefGHK9uO5pyJwwDfVVOzlRqAEDwGN9Jt2CET8oRkyCMzfvOFm9G9uXFqK+2ruLbZrqDqHmvXVIGXQV4lPSQ67ni0tA5oRpaD11Eif27nCgQwoWA8AjYvmQ881ZyLl5tiO7zwBQs/VtfPT7R7R8rBZoasChLW8ioWcmkvsPDrmeiIW0ERMRn9ILR3f+g88p9AgDwAOxySkYec9TyJwwzZmCZ4Z5dE/dKTuAw9srEGg8gdRh1zhyIrPbFcOQOuRrpy8a4p2GXMcAcJkXwzy6cZgocjEAXOTlMI9uHCaKTAwAN2ga5tGNw0SRhwHgMN3DPLpxmCiyMAAcFE7DPLpxmCgyMAAcEo7DPLpxmCj8MQAcEM7DPLpxmCi8MQBCECnDPLpxmCh8MQC6KOKGeXTjMFFYYgB0QSQP8+jGYaLwwgDopGgY5tGNw0ThgwEQpGgb5tGNw0ThgQEQhGgd5tGNw0T6MQA6YMIwj24cJtKHAXAZJg3z6MZhIj0YAO0xdJhHNw4TeY8BcAHTh3l04zCRtxgA5+AwT/jgMJE3GABncJgn/HCYyH0MAHCYJ5xxmMhdRgeAG8M89fs+wbYlc6NqmEe3tmGi1KETnNlD4zDRWZbuBnSJS8nA2LnPIfOaGxyt2y1rKHqNvs7RmgT0GpOLHjmjHa2ZMf56jJu/FAlpfRytG0mMDIAeOWMw/qEX0X3AcFfqD7xpNiBG/tO6Q6zT/6YuSO43GOMefBGpg8e7Uj/cGfe/tM+kWzB2Tgniuqe5to3E9P7oluXMlYMEdMsagsT0/q7Vj01Owej7FqKf/1bXthGujAqA7BvvxpCZD0N8zlzcczlOXMhCpyX1znZ9G2L5cOW35yH7xrtd31Y4MSYA0q+aggHT7vBse1Zc6LPudJoVm+DZtgZMuwPpV03xbHu6mREALh5DUvQx6RyOEX9Lt48hKbqYdA7HiADw4hiSoosp53CMCICQrsNXipfzRqDaD8pD/rmbwIgAaOjidd928yns/OPjqP2gwuGOyG1Hd/4dO//4eJfvCtRQ86XDHYUnIwKgft9uNNZWd2qdpqMHsW3xHNRsXedSV+S2mq3rsG3xHDQdPdip9Rprq1G/b7dLXYUXIwIAysaeNcuCXvzYZ9uwdeEs1Feb8Z8gmtVX78bWhbM6NfizZ80yY24qakYAAKjdVoaqtSs6XG7/xtXY/kIRWuqPetAVeaGl/ii2v1CE/RtXd7hs1doVqN1W5kFX4SH0Oy1EkL1vLMfJr3Zj4E2zL/pYsLG2GnvWLDPqh28SFWjFp6sWoO6TLfz5n8OoAABO7wnUflCBbllDzn7U03Co6vQxnyG7fSbjz/98xgUAAEDZqP9yF+q/3KW7E9KBP/+zjDkHQEQXYwAQGYwBQGQwBgCRwRgARAZjABAZjAFAZDAGAJHBGABEBmMAEBmMAUBkMAYAkcEYAEQGM3MaMNqIdXa81e0HktjNjUaPz0YbBkCES79qSrs3uHCbqTfQiDY8BIhg2TfejRF3PqHloSeJ6f0x4s4njHuWXrRhAEQor591eCmmPUsv2jAAIlGYPevQpGfpRRv+1CJQuD3r0KRn6UUbBkAECsdnHZryLL1owwCIQFZsgu4WLuL2x4/kDgYAkcEYAEQGYwAQGYwBQGQwBgCRwTgLYIhDW9bi2OcfBLVsyqCxyJwwzeWOKBwwAAxx7PMPcGDT60EvzwAwAw8BiAzGACAyGAOAyGAMACKDMQCIDMYAIDIYA4DIYAwAIoMxAIgMxgAgMhgDgMhgDAAigzEAiAzGACAyGAOAyGAMACKDMQCIDMYAIDIYA4DIYAwAIoMxAIgMxrsCuyRl0Niwqt2ZddyuH061TccAcEnmhGlhdWttt/sJt78vBYeHAEQGYwAQGYwBQGQwBgCRwRgARAZjAATBbm7U3QJ1kt3UoLuFiMAACELDoSrdLVAnNdR8qbuFiMAACEL9vt1orK3W3QYFqbG2GvX7dutuIyIwAIKhbOxZs0x3FxSkPWuWAcrW3UZEYAAEqXZbGarWrtDdBnWgau0K1G4r091GxOClwJ2w943lOPnVbgy8aTYS0/vrbofO0VhbjT1rlvHN30lSXpindDcRccRCt6whSMocACsuUXc3gAjiUzMR1yMNANB8/Aia6g4ByqEfrdv1Q2A3N6LhUNXpY37u9nca9wC6Qtmo/3IX6r/cpbsTopDwHACRwRgARAZjABAZjAFAZDAGAJHBGABEBmMAEBmMAUBkMAtAk+4miEiLJktB1enugoi0OGEJ5JjuLohIA8EJCwADgMhE6nQAHNXdBxFpccJSSj7V3QUReU9Bjlsi6kPdjRCR9wRqj2UptV13I0TkPSWyy2pMSNgOQP+tXYjIUxbsXQIA5YV5XwAYqLcdIvKSapVBFgCIqHW6myEiDymcOniwd5UFAErJX3X3Q0QesvDRzFWrAhYAxAWa1wJo0dwSEXnnbeDMNOC1SzYfB7BZaztE5BlL2euB88eB/1dTL0TkrZaW5tgK4JwACMT6VgBo1dYSEXnl7wVLS+uBcwKg4DelBxTkDX09EZFH3m77w3l3BBKo//S+FyLyUsD2rWz783kBEEj1rQGw3/OOiMgTCrKlYHHp2fmf8wKgoLi0FcByz7siIm8I/uvcLy+6KWiMtJYAOOFZQ0TkldYWu+mVc1+4KACuW7TpiCj1vHc9EZEXFOSNqc9uPnjua+3eFrypNf4ZcC+AKKpYsBde/Fo7pj6/7jAEy9xviYi8oJS8k1dSWXrh65d8MEhzc9zTAA672RQRecMngcfbe/2SATD1+XWHRdQj7rVERF5QkPcnl2xod+L3so8Gy02pXA4OCRFFNIF6TC5x16/LBoAUwwZwP4CAG40RkevK8koqVl/qmx0+HNRfUvEeBC842xMReaA54PPNvtRvfyDIpwM3+hJ/CuBjx9oiIvcpPFOwoHTn5RYJKgCmP7P2ZMD2zYTCKWc6IyKXVTXGJv6qo4WCCgAAKFhc+iEEPwutJyLygBJR905/Zu3JjhYMOgAAIK+k4lkF4Z2DiMKYEvl13qLKoG7026kAEEDZPuuHAD7vUmdE5LYNdor1aLALS1e2sP6h/OE+O7ARCj27sj4RuUBw1GcFxk9esHFvsKt0ag+gTcGC0p22WP8KoLkr6xOR4wIqILd35s0PdDEAACB/Ydl6APd2dX0iclTRlMXlf+nsSl0OAADwl1S8rJT8IpQaRBQagSr2l1Qs6dq6DigvzPsxgKedqEVEwROo3+aVVM7u6voh7QG08ZdU/FqJ8BoBIm+9ur+675xQCjgSAAAwZVH5UwL1kFP1iOgyFF4KpPpun7lqVUiDeo4cApyrvChvNhSWAIhxujYRnT7mzyupfMyZWi4oLZqSZyn7NQAZbtQnMlQAggf8iyocu12fKwEAAGXz/EMssV9XIsPd2gaRQQ4rW+7oykd9l+PYOYALTVlcvrtVYiZBIahrkonokjYoS8Y7/eYHXNwDaKMAqSzKvUcpWQQgye3tEUURpUSWJJ88+fCE373b4sYGXA+ANuVz80YiBiugcLVX2ySKYHtF1Oxgp/q6yrVDgAv5l1TsCKT4rhWlfgrAlTQjigItSmRxoNk32u03P+DhHsC5yor8Y0Sp3wCYrmP7RGFJsM6y7Tm5z27Y5d0mNSor8k87EwRjdfZBpNl7AJ7wl1T82esNaw0AAFg5Y4avb//9P1CQYgBX6O6HyEMbLNhP5pZseENXA9oDoM1HxaPiao/1+p4o9RCAMbr7IXJJKwR/tcVaeGakXquwCYBzVczLvdq2rFkCdTv40SFFA8EOsdWKJrS8fOEjunUKywBo887ciT2arbhblMhMUeqfIUjQ3RNRkFoh+DuAv6EVr/qXVOzQ3VB7wjoAzrWxaFJiAL4pypZpEEwGMA5AnO6+iM5oUpDtAlWqbFlvt1rlBUtL63U31ZGICYAL/WXujfFJVsNYsdRIUWqYQF0JoK+CZALIgEB401JyQDOAegB1AE4AqIfCCQi+UCK7LNi77BZrlz+9fO+ZZ2lGlP8DQ/XxSWI6BewAAAAASUVORK5CYII=" alt="Hemma" style="width:64px;height:64px;object-fit:contain;margin-bottom:14px;">
        <h2>Smart Inventory Assistant</h2>
        <p>Hola, soy el asistente de inventario de Hemma. Puedo consultar el stock en tiempo real, identificar productos críticos, calcular valores y registrar incidencias operativas. ¿En qué te ayudo?</p>
      </div>
    </div>

    <div class="input-area">
      <div class="input-row">
        <textarea id="msg-input" rows="1"
          placeholder="Ej: ¿Qué productos tienen bajo stock?"
          oninput="autoResize(this)"
          onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();sendMsg();}">
        </textarea>
        <button id="send-btn" onclick="sendMsg()" title="Enviar">➤</button>
      </div>
      <p class="input-hint">Enter para enviar · Shift+Enter para nueva línea</p>
    </div>
  </div>

</div>

<script>
  const chatEl    = document.getElementById('chat');
  const inputEl   = document.getElementById('msg-input');
  const sendBtn   = document.getElementById('send-btn');
  const history   = [];
  let   isLoading = false;
  const sessionId = (crypto.randomUUID && crypto.randomUUID())
    || `sess-${Date.now()}-${Math.random().toString(16).slice(2)}`;

  function autoResize(el) {
    el.style.height = 'auto';
    el.style.height = Math.min(el.scrollHeight, 120) + 'px';
  }

  function addMsg(text, role) {
    const welcome = chatEl.querySelector('.welcome');
    if (welcome) welcome.remove();

    const wrap = document.createElement('div');
    wrap.className = `msg-wrap ${role}`;

    if (role === 'bot') {
      const label = document.createElement('div');
      label.className = 'msg-label';
      label.innerHTML = '<div class="msg-label-dot">HM</div> Hemma Assistant';
      wrap.appendChild(label);
    }
    if (role === 'system') {
      const label = document.createElement('div');
      label.className = 'msg-label';
      label.innerHTML = '<div class="msg-label-dot">🔔</div> Sistema';
      wrap.appendChild(label);
    }

    const bubble = document.createElement('div');
    bubble.className = `bubble ${role}`;
    bubble.textContent = text;
    wrap.appendChild(bubble);
    chatEl.appendChild(wrap);
    chatEl.scrollTop = chatEl.scrollHeight;
  }

  function addTyping() {
    const div = document.createElement('div');
    div.className = 'typing';
    div.innerHTML = '<span></span><span></span><span></span>';
    chatEl.appendChild(div);
    chatEl.scrollTop = chatEl.scrollHeight;
    return div;
  }

  async function send(text) {
    if (!text.trim() || isLoading) return;
    isLoading = true;
    sendBtn.disabled = true;
    inputEl.value = '';
    inputEl.style.height = 'auto';

    addMsg(text, 'user');
    history.push({ role: 'user', content: text });
    const typing = addTyping();

    try {
      const res = await fetch('/chat', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ message: text, history, session_id: sessionId })
      });
      const data = await res.json();
      typing.remove();
      const reply = data.reply || 'Error al obtener respuesta.';
      addMsg(reply, 'bot');
      history.push({ role: 'assistant', content: reply });
      if (data.escalated) {
        addMsg('Tu consulta fue escalada automáticamente a un encargado por baja confianza o producto no encontrado.', 'system');
      }
    } catch (e) {
      typing.remove();
      addMsg('Error de conexión. Verifica tu red e intenta de nuevo.', 'bot');
    } finally {
      isLoading = false;
      sendBtn.disabled = false;
      inputEl.focus();
    }
  }

  function sendMsg() { send(inputEl.value.trim()); }

  async function escalateToManager() {
    if (isLoading) return;
    isLoading = true;
    sendBtn.disabled = true;

    try {
      const res = await fetch('/escalate', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ session_id: sessionId })
      });
      const data = await res.json();
      addMsg(data.message || 'Te estamos conectando con un encargado.', 'system');
    } catch (e) {
      addMsg('No se pudo contactar a un encargado. Intenta de nuevo.', 'system');
    } finally {
      isLoading = false;
      sendBtn.disabled = false;
    }
  }
</script>

</body>
</html>
