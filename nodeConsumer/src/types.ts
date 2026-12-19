export type JobType = 'send_email' | 'resize_image';

export interface SendEmailPayload {
  to: string;
  subject: string;
  body: string;
}

export interface ResizeImagePayload {
  path: string;
  width: number;
  height: number;
}

export type JobPayload = SendEmailPayload | ResizeImagePayload;

export interface Job<T extends JobType = JobType> {
  type: T;
  payload: T extends 'send_email'
    ? SendEmailPayload
    : T extends 'resize_image'
      ? ResizeImagePayload
      : never;
  attempts: number;
  enqueuedAt: string;
}