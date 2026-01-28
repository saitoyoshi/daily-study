#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int twoe(int n) {
	int r = 1;
	for (int i = 0; i < n-1; i++) {
		r *= 2;
	}
	return r;
}
int main(void)
{
  int h;
  scanf("%d",&h);
  int cnt = 0;
  int r = 0;
  while (1) {
	cnt++;
	r += twoe(cnt);
	if (h < r) {
		printf("%d\n", cnt);
		return 0;
	}
  }
  return 0;
}
