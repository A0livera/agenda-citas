/**
 * Fondo con forma de calendario: los espacios se iluminan cerca del cursor,
 * una onda sale de cada clic y, cada poco, uno se "reserva" con una marca.
 *
 * Es decorativo. Con "reducir movimiento" activado se dibuja una vez y no se anima.
 */
const lienzo = document.getElementById('fondo');

if (lienzo) {
    const ctx = lienzo.getContext('2d');
    const cuadricula = document.createElement('canvas');
    const movimientoReducido = matchMedia('(prefers-reduced-motion: reduce)');
    const color = getComputedStyle(document.documentElement).getPropertyValue('--color-marca').trim();

    const ANCHO = 64;
    const ALTO = 44;
    const SEPARACION = 6;
    const ALCANCE = 210;
    const ALCANCE_ONDA = 640;
    const OPACIDAD = 0.55;
    const DURACION_RESERVA = 3200;
    const ANCHO_CONTENIDO = 1024;

    let columnas = 0;
    let filas = 0;
    let energia = new Float32Array(0);
    let ondas = [];
    let reservas = [];
    let anterior = 0;
    let cuadro = null;

    // Detrás del texto el efecto es más tenue, para no estorbar la lectura.
    const intensidad = (x) => (Math.abs(x - innerWidth / 2) < ANCHO_CONTENIDO / 2 ? 0.38 : 1);

    const centro = (columna, fila) => [(columna + 0.5) * ANCHO, (fila + 0.5) * ALTO];

    function espacio(contexto, columna, fila, crece = 0) {
        contexto.beginPath();
        contexto.roundRect(
            columna * ANCHO + SEPARACION / 2 - crece,
            fila * ALTO + SEPARACION / 2 - crece,
            ANCHO - SEPARACION + crece * 2,
            ALTO - SEPARACION + crece * 2,
            8,
        );
    }

    function resplandor(contexto, x, y, opacidad) {
        const radio = Math.min(560, innerWidth * 0.6);
        const degradado = contexto.createRadialGradient(x, y, 0, x, y, radio);
        degradado.addColorStop(0, color);
        // El mismo color sin opacidad: con 'transparent' el borde se vería gris.
        degradado.addColorStop(1, `${color}00`);
        contexto.globalAlpha = opacidad;
        contexto.fillStyle = degradado;
        contexto.fillRect(0, 0, innerWidth, innerHeight);
    }

    function marca(columna, fila, opacidad) {
        const [x, y] = centro(columna, fila);
        ctx.globalAlpha = opacidad;
        ctx.beginPath();
        ctx.moveTo(x - 7, y);
        ctx.lineTo(x - 2, y + 5);
        ctx.lineTo(x + 8, y - 6);
        ctx.stroke();
    }

    function ajustar() {
        const escala = Math.min(devicePixelRatio || 1, 2);

        for (const c of [lienzo, cuadricula]) {
            c.width = innerWidth * escala;
            c.height = innerHeight * escala;
            c.getContext('2d').setTransform(escala, 0, 0, escala, 0, 0);
        }

        columnas = Math.ceil(innerWidth / ANCHO);
        filas = Math.ceil(innerHeight / ALTO);
        energia = new Float32Array(columnas * filas);
        reservas = [];

        // La cuadrícula no cambia: se dibuja una vez y se reutiliza.
        const base = cuadricula.getContext('2d');
        resplandor(base, innerWidth, 0, 0.26);
        resplandor(base, 0, innerHeight, 0.12);
        base.strokeStyle = color;

        for (let fila = 0; fila < filas; fila++) {
            for (let columna = 0; columna < columnas; columna++) {
                base.globalAlpha = 0.24 * intensidad(centro(columna, fila)[0]);
                espacio(base, columna, fila);
                base.stroke();
            }
        }

        dibujar();
    }

    function dibujar() {
        ctx.clearRect(0, 0, innerWidth, innerHeight);
        ctx.drawImage(cuadricula, 0, 0, innerWidth, innerHeight);
        ctx.fillStyle = color;

        energia.forEach((valor, i) => {
            if (valor < 0.01) return;

            const columna = i % columnas;
            const fila = Math.floor(i / columnas);
            ctx.globalAlpha = valor * OPACIDAD * intensidad(centro(columna, fila)[0]);
            espacio(ctx, columna, fila, valor * 2.5);
            ctx.fill();
        });

        ctx.strokeStyle = 'white';
        ctx.lineWidth = 2.5;
        ctx.lineCap = ctx.lineJoin = 'round';
        reservas.forEach(({ i, edad }) => {
            marca(i % columnas, Math.floor(i / columnas), Math.sin((edad / DURACION_RESERVA) * Math.PI));
        });

        ctx.globalAlpha = 1;
    }

    function iluminar(x, y, alcance, fuerza) {
        const desdeColumna = Math.max(0, Math.floor((x - alcance) / ANCHO));
        const hastaColumna = Math.min(columnas - 1, Math.floor((x + alcance) / ANCHO));
        const desdeFila = Math.max(0, Math.floor((y - alcance) / ALTO));
        const hastaFila = Math.min(filas - 1, Math.floor((y + alcance) / ALTO));

        for (let fila = desdeFila; fila <= hastaFila; fila++) {
            for (let columna = desdeColumna; columna <= hastaColumna; columna++) {
                const [cx, cy] = centro(columna, fila);
                const valor = fuerza(Math.hypot(cx - x, cy - y));
                const i = fila * columnas + columna;
                energia[i] = Math.max(energia[i], valor);
            }
        }
    }

    function animar(ahora) {
        const paso = Math.min(ahora - anterior, 50);
        anterior = ahora;

        const apagado = Math.exp(-paso / 600);
        energia.forEach((valor, i) => (energia[i] = valor * apagado));

        ondas = ondas.filter((onda) => (onda.radio += paso * 0.6) < ALCANCE_ONDA);
        ondas.forEach(({ x, y, radio }) => {
            const fuerza = 0.9 * (1 - radio / ALCANCE_ONDA);
            iluminar(x, y, radio + ANCHO, (d) => fuerza * Math.max(0, 1 - Math.abs(d - radio) / ANCHO));
        });

        reservas = reservas.filter((reserva) => (reserva.edad += paso) < DURACION_RESERVA);
        reservas.forEach(({ i, edad }) => {
            energia[i] = Math.max(energia[i], Math.sin((edad / DURACION_RESERVA) * Math.PI));
        });

        dibujar();

        const activo = ondas.length || reservas.length || energia.some((valor) => valor >= 0.01);
        cuadro = activo ? requestAnimationFrame(animar) : null;
    }

    function despertar() {
        if (cuadro === null) {
            anterior = performance.now();
            cuadro = requestAnimationFrame(animar);
        }
    }

    addEventListener('resize', ajustar);

    addEventListener('pointermove', ({ clientX, clientY }) => {
        if (movimientoReducido.matches) return;
        iluminar(clientX, clientY, ALCANCE, (d) => Math.max(0, 1 - d / ALCANCE) ** 1.5);
        despertar();
    }, { passive: true });

    addEventListener('pointerdown', ({ clientX, clientY }) => {
        if (movimientoReducido.matches) return;
        ondas.push({ x: clientX, y: clientY, radio: 0 });
        despertar();
    }, { passive: true });

    setInterval(() => {
        if (movimientoReducido.matches || document.hidden) return;
        // En pantallas pequeñas hay menos espacios, así que también menos reservas.
        if (Math.random() > energia.length / 300) return;
        reservas.push({ i: Math.floor(Math.random() * energia.length), edad: 0 });
        despertar();
    }, 500);

    ajustar();
}
