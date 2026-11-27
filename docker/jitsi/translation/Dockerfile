FROM node:24-bookworm-slim
WORKDIR /app
COPY --chmod=0644 package.json package-lock.json ./
RUN npm ci --omit=dev --ignore-scripts
COPY --chmod=0644 audio.mjs server.mjs ./
USER node
EXPOSE 8080
CMD ["node", "server.mjs"]
