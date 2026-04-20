import cv2
import numpy as np
import matplotlib.pyplot as plt

# 1. Cargar la imagen en escala de grises
# (Asegúrate de guardar tu imagen como 'segmentar.png' en la misma carpeta)
img = cv2.imread('segmentar.png', cv2.IMREAD_GRAYSCALE)

# 2. Binarizar la imagen (asegurar que sea solo 0 y 255)
_, thresh = cv2.threshold(img, 127, 255, cv2.THRESH_BINARY)

# 3. Calcular proyecciones
# Proyección vertical: sumamos a lo largo de las columnas (axis=0)
proyeccion_vertical = np.sum(thresh, axis=0)

# Proyección horizontal: sumamos a lo largo de las filas (axis=1)
proyeccion_horizontal = np.sum(thresh, axis=1)

# 4. Graficar los resultados
fig, axs = plt.subplots(2, 2, figsize=(12, 8))

# Mostrar imagen original
axs[0, 0].imshow(thresh, cmap='gray')
axs[0, 0].set_title('Imagen Original Binarizada')
axs[0, 0].axis('off')

# Graficar Proyección Vertical (debajo de la imagen)
axs[1, 0].plot(proyeccion_vertical)
axs[1, 0].set_title('Proyección Vertical (Segmentación de letras)')
axs[1, 0].set_xlim([0, img.shape[1]])

# Graficar Proyección Horizontal (a la derecha de la imagen)
# Invertimos el eje Y para que coincida con la imagen
axs[0, 1].plot(proyeccion_horizontal, range(img.shape[0]))
axs[0, 1].set_title('Proyección Horizontal (Posición de la línea)')
axs[0, 1].set_ylim([img.shape[0], 0]) 

# Ocultar el último gráfico vacío
axs[1, 1].axis('off')

plt.tight_layout()
plt.show()