import http from 'k6/http';
import { stages, random, comment } from "./common.js";

export const options = {
    scenarios: {
        "ok": {
            executor: "ramping-vus",
            exec: "ok",
            startVUs: 8,
            startTime: '0s',
            gracefulRampDown: '0s',
            gracefulStop: '0s',
            stages: stages,
        },
    }
};

export function ok() {
    http.get(
        `http://ap-nginx:80/test`,
        {
            'tags': { 'name': 'ok' },
            'timeout': '10s',
            'responseType': 'none'
        }
    );
}