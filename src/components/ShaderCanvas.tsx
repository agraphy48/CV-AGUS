import React, { useEffect, useRef } from 'react';

export const ShaderCanvas: React.FC = () => {
  const canvasRef = useRef<HTMLCanvasElement>(null);

  useEffect(() => {
    const canvas = canvasRef.current;
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    let animationFrameId: number;
    let width = (canvas.width = window.innerWidth);
    let height = (canvas.height = window.innerHeight);

    const handleResize = () => {
      if (!canvas) return;
      width = canvas.width = window.innerWidth;
      height = canvas.height = window.innerHeight;
    };

    window.addEventListener('resize', handleResize);

    // Mouse interactive effect
    let mouseX = width / 2;
    let mouseY = height / 2;

    const handleMouseMove = (e: MouseEvent) => {
      mouseX = e.clientX;
      mouseY = e.clientY;
    };

    window.addEventListener('mousemove', handleMouseMove);

    // Grid nodes
    const cols = Math.floor(width / 60) + 2;
    const rows = Math.floor(height / 60) + 2;
    let time = 0;

    const render = () => {
      time += 0.015;
      ctx.clearRect(0, 0, width, height);

      // Draw dark background gradient
      const bgGradient = ctx.createLinearGradient(0, 0, width, height);
      bgGradient.addColorStop(0, '#020617');
      bgGradient.addColorStop(0.5, '#0b1329');
      bgGradient.addColorStop(1, '#020617');
      ctx.fillStyle = bgGradient;
      ctx.fillRect(0, 0, width, height);

      // Draw subtle glowing mesh grid
      const gridSpacing = 70;
      const numX = Math.ceil(width / gridSpacing) + 1;
      const numY = Math.ceil(height / gridSpacing) + 1;

      ctx.lineWidth = 0.6;

      for (let i = 0; i < numX; i++) {
        for (let j = 0; j < numY; j++) {
          const x = i * gridSpacing;
          const y = j * gridSpacing;

          // Compute wave displacement
          const distToMouse = Math.hypot(x - mouseX, y - mouseY);
          const mouseFactor = Math.max(0, 1 - distToMouse / 250);

          const offsetX = Math.sin(time + i * 0.3 + j * 0.2) * 8 + (mouseX - x) * 0.03 * mouseFactor;
          const offsetY = Math.cos(time + j * 0.3 + i * 0.2) * 8 + (mouseY - y) * 0.03 * mouseFactor;

          const px = x + offsetX;
          const py = y + offsetY;

          // Draw horizontal connection
          if (i < numX - 1) {
            const nextX = (i + 1) * gridSpacing + Math.sin(time + (i + 1) * 0.3 + j * 0.2) * 8;
            const nextY = y + Math.cos(time + j * 0.3 + (i + 1) * 0.2) * 8;

            const alpha = 0.04 + mouseFactor * 0.15 + (Math.sin(time + i) + 1) * 0.02;
            ctx.strokeStyle = `rgba(245, 158, 11, ${alpha})`;
            ctx.beginPath();
            ctx.moveTo(px, py);
            ctx.lineTo(nextX, nextY);
            ctx.stroke();
          }

          // Draw vertical connection
          if (j < numY - 1) {
            const nextX = px;
            const nextY = (j + 1) * gridSpacing + Math.cos(time + (j + 1) * 0.3 + i * 0.2) * 8;

            const alpha = 0.04 + mouseFactor * 0.15 + (Math.cos(time + j) + 1) * 0.02;
            ctx.strokeStyle = `rgba(56, 189, 248, ${alpha})`;
            ctx.beginPath();
            ctx.moveTo(px, py);
            ctx.lineTo(nextX, nextY);
            ctx.stroke();
          }

          // Draw node dots at intersections
          if (i % 2 === 0 && j % 2 === 0) {
            ctx.fillStyle = mouseFactor > 0.2 ? 'rgba(245, 158, 11, 0.5)' : 'rgba(148, 163, 184, 0.15)';
            ctx.beginPath();
            ctx.arc(px, py, 1.2 + mouseFactor * 2, 0, Math.PI * 2);
            ctx.fill();
          }
        }
      }

      // Draw subtle ambient light circles in corners
      const glow1 = ctx.createRadialGradient(width * 0.2, height * 0.2, 0, width * 0.2, height * 0.2, 400);
      glow1.addColorStop(0, 'rgba(245, 158, 11, 0.05)');
      glow1.addColorStop(1, 'rgba(0, 0, 0, 0)');
      ctx.fillStyle = glow1;
      ctx.fillRect(0, 0, width, height);

      const glow2 = ctx.createRadialGradient(width * 0.8, height * 0.6, 0, width * 0.8, height * 0.6, 500);
      glow2.addColorStop(0, 'rgba(14, 165, 233, 0.04)');
      glow2.addColorStop(1, 'rgba(0, 0, 0, 0)');
      ctx.fillStyle = glow2;
      ctx.fillRect(0, 0, width, height);

      animationFrameId = requestAnimationFrame(render);
    };

    render();

    return () => {
      window.removeEventListener('resize', handleResize);
      window.removeEventListener('mousemove', handleMouseMove);
      cancelAnimationFrame(animationFrameId);
    };
  }, []);

  return (
    <canvas
      ref={canvasRef}
      className="fixed inset-0 pointer-events-none z-0 opacity-70"
    />
  );
};
