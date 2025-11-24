<style>
    /* ---------- CARD DEL FORMULARIO ---------- */
    .form-card { 
        background: #fff; 
        padding: 30px; 
        border-radius: 12px; 
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        max-width: 600px; 
        margin: 20px auto; 
    }

    .form-card h1 { 
        font-family: 'Poppins', sans-serif; 
        color: #223c6a; 
        font-size: 1.8rem; 
        margin-bottom: 25px; 
        border-bottom: 2px solid #f3f4f6; 
        padding-bottom: 15px; 
    }

    /* ---------- CAMPOS ---------- */
    .form-group { margin-bottom: 20px; }

    .form-group label { 
        display: block; 
        margin-bottom: 8px; 
        font-weight: 600; 
        color: #333; 
        font-size: 0.95rem;
    }

    .input-control {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        box-sizing: border-box; 
        transition: all 0.3s;
        font-family: 'Roboto', sans-serif;
        font-size: 1rem;
        background-color: #fafafa;
    }
    
    .input-control:focus {
        border-color: #223c6a;
        box-shadow: 0 0 0 3px rgba(34, 60, 106, 0.1);
        background-color: #fff;
        outline: none;
    }

    textarea.input-control { resize: vertical; min-height: 100px; }

    /* ---------- BOTONES ---------- */
    .btn-submit, .btn-update {
        background-color: #223c6a; 
        color: white;
        padding: 12px 25px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 1rem;
        font-weight: 600;
        margin-top: 25px;
        transition: all 0.3s;
        box-shadow: 0 4px 6px rgba(34, 60, 106, 0.2);
    }

    .btn-submit:hover, .btn-update:hover {
        background-color: #1a3058;
        box-shadow: 0 6px 8px rgba(34, 60, 106, 0.3);
    }
</style>
