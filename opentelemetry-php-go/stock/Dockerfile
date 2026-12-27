FROM golang:1.27.4-alpine AS build
WORKDIR /src
COPY go.* ./
RUN go mod download
COPY *.go ./
RUN CGO_ENABLED=0 go build -o /stock .

FROM alpine:3
COPY --from=build /stock /stock
CMD ["/stock"]
